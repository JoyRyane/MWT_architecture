<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    // public function index()
    // {
    //     $images = [
    //         ['src' => 'image/img1.png','alt' => 'Web Design','title' => __('messages.titre1'), 'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')], 
    //         ['src' => 'image/img2.png','alt' => 'Web Design','title' => __('messages.titre2'), 'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //         ['src' => 'image/img3.png','alt' => 'Web Design','title' => __('messages.titre3'), 'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //         ['src' => 'image/img4.png','alt' => 'Web Design','title' => __('messages.titre4'),'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //         ['src' => 'image/img5.png','alt' => 'Web Design','title' => __('messages.titre5'),'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //         ['src' => 'image/img6.png','alt' => 'Web Design','title' => __('messages.titre6'),'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //         ['src' => 'image/img7.png','alt' => 'Web Design','title' => __('messages.titre7'),'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
            
    //         ['src' => 'image/img8.png','alt' => 'Web Design','title' => __('messages.titre8'),'programme' => __('messages.programme8'), 'lieu' => __('messages.lieu8'), 'client' => __('messages.client8'),
    //         'superficie' => __('messages.superficie9'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
            
    //         ['src' => 'image/img9.png','alt' => 'Web Design','title' => __('messages.titre9'),'programme' => __('messages.programm9'), 'lieu' => __('messages.lieu9'), 'client' => __('messages.client9'),
    //         'superficie' => __('messages.superficie9'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut9')],
            
    //         ['src' => 'image/img10.png', 'alt' => 'Web Design','title' => __('messages.titre10'), 'programme' => __('messages.programme10'), 'lieu' => __('messages.lieu10'), 'client' => __('messages.client10'),
    //         'superficie' => __('messages.superficie10'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission10'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut10')],
            
    //         ['src' => 'image/img11.png','alt' => 'Web Design','title' => __('messages.titre11'), 'programme' => __('messages.programme11'), 'lieu' => __('messages.lieu11'), 'client' => __('messages.client11'),
    //         'superficie' => __('messages.superficie11'), 'team' => __('messages.team_architecte'), 'mission' => __('messages.mission11'),'cost' => __('messages.cost_text') , 'statut' => __('messages.statut11')],
    //     ];

    //     return view('welcome', compact('images'));
    // }
    public function index()
    {
        $images = json_decode(
            file_get_contents(resource_path('data/projects.json')),
            true
        );

        return view('welcome', compact('images'));
    }

    // public function detail(Request $request)
    // {
    //     $programme  = $request-> query('programme');
    //     $lieu       = $request-> query('lieu');
    //     $client     = $request-> query('client');
    //     $superficie = $request-> query('superficie');
    //     $team       = $request-> query('team');
    //     $mission    = $request-> query('mission');
    //     $statut     = $request-> query('statut');

    //     $src        = $request-> query('src');
    //     $alt        = $request-> query('alt');
    //     // dd($request->all());
    //     return view('detail' , compact('src', 'alt', 'programme', 'lieu', 'client','superficie','team','mission','statut'));
    // }

    public function detail($id)
    {
        $projects = json_decode(
            file_get_contents(resource_path('data/projects.json')),
            true
        );

        $project = collect($projects)->firstWhere('id', (int)$id);

        if (!$project) {
            abort(404);
        }

        return view('detail', compact('project'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function changeLanguage($lang): RedirectResponse
    {
        Session::put('locale', $lang);
        App::setLocale($lang);

        return redirect()->back();
    }
}
