<?php

namespace App\Console\Commands;

use App\Models\ApplicationDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateApplicationDocuments extends Command
{
    protected $signature = 'documents:migrate-private {--dry-run : Show planned moves without copying} {--delete-public : Delete the public original only after private copy verification}';
    protected $description = 'Copy existing application documents into the private documents disk and update paths safely';

    public function handle(): int
    {
        $source = Storage::disk('public');
        $target = Storage::disk('private_documents');
        $moved = 0; $missing = 0;
        ApplicationDocument::query()->orderBy('id')->chunkById(100, function ($documents) use ($source, $target, &$moved, &$missing) {
            foreach ($documents as $document) {
                $old = $document->file_path;
                if ($target->exists($old)) {
                    if ($source->exists($old) && $this->option('delete-public') && ! $this->option('dry-run')) {
                        if (hash('sha256', $target->get($old)) === hash('sha256', $source->get($old))) {
                            $source->delete($old);
                            $this->line("Removed verified public original {$old}");
                        } else {
                            $this->error("Size mismatch for existing private copy of document #{$document->id}; public original retained.");
                        }
                    }
                    continue;
                }
                if (! $source->exists($old)) {
                    $this->warn("Missing source for document #{$document->id}: {$old}");
                    $missing++;
                    continue;
                }
                if ($this->option('dry-run')) {
                    $this->line("Would copy {$old}");
                    continue;
                }
                $contents = $source->get($old);
                $target->put($old, $contents);
                if (! $target->exists($old) || hash('sha256', $target->get($old)) !== hash('sha256', $source->get($old))) {
                    $this->error("Verification failed for document #{$document->id}; path not updated.");
                    continue;
                }
                $document->update(['file_path' => $old]);
                if ($this->option('delete-public')) $source->delete($old);
                $moved++;
            }
        });
        $this->info("Verified copies: {$moved}; missing sources: {$missing}");
        if ($missing > 0) $this->warn('Do not delete the old public files until missing files are investigated.');
        return self::SUCCESS;
    }
}
