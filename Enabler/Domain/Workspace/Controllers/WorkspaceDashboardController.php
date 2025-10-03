<?php

namespace Enabler\Domain\Workspace\Controllers;

use Inertia\Response;
use App\Http\Controllers\Controller;

class WorkspaceDashboardController extends Controller
{

    public function index(): Response
    {  
        return inertia('Workspace/Dashboard/Index', [
            'posts' => \App\Models\Post::all(),
            'workspaces' => auth()->user()->workspaces()->get()->toArray()
        ]);
    }

}
