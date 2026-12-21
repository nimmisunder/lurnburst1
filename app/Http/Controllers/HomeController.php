<?php

namespace App\Http\Controllers;

use App\Models\Interviewer;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Interviewer::query()->with('technologies')->where('is_available', true);

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('designation', 'like', "%{$term}%")
                    ->orWhere('company', 'like', "%{$term}%")
                    ->orWhereHas('technologies', fn ($tech) => $tech->where('name', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('technology')) {
            $query->whereHas('technologies', fn ($tech) => $tech->where('slug', $request->query('technology')));
        }
        if ($request->filled('role')) {
            $query->where('designation', 'like', '%'.str_replace('-', ' ', $request->query('role')).'%');
        }
        if ($request->filled('company')) {
            $query->where('company', 'like', '%'.$request->query('company').'%');
        }
        if ($request->filled('experience')) {
            [$min, $max] = array_pad(explode('-', $request->query('experience'), 2), 2, null);
            $query->where('experience_years', '>=', (int) $min);
            if ($max !== null && $max !== '') $query->where('experience_years', '<=', (int) $max);
        }

        $interviewers = $query->orderByDesc('experience_years')->paginate(9)->withQueryString();
        $technologies = Technology::query()->orderBy('name')->get();
        $companies = Interviewer::query()->where('is_available', true)->whereNotNull('company')->distinct()->orderBy('company')->pluck('company');

        return view('home', compact('interviewers', 'technologies', 'companies'));
    }
}
