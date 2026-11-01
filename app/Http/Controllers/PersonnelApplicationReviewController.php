<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\View\View;

class PersonnelApplicationReviewController extends Controller
{
    public function show(Application $application): View
    {
        $application->load(['client', 'familyMembers', 'documents.checker', 'assignedSocialWorker', 'user', 'creator', 'statusHistories.user', 'additionalDocumentRequests.requester']);
        $beneficiaryApplications = $application->client->applications()->with(['user', 'creator', 'statusHistories.user', 'documents', 'additionalDocumentRequests.requester'])->latest('created_at')->get();
        $socialWorkers = User::where('role', 'personnel')->orderBy('name')->get();

        return view('personnel.applications.show', compact('application', 'socialWorkers', 'beneficiaryApplications'));
    }
}
