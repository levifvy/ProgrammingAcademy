<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::with(['team', 'course', 'user.images'])->orderBy('name')->get();

        return view('players.index', compact('players'));
    }

    public function create()
    {
        $teams = Team::with('category')->orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('players.create', compact('teams', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'age' => ['required', 'integer', 'min:14', 'max:100'],
            'nif' => ['required', 'string', 'max:30', 'unique:players,nif'],
            'team_id' => ['nullable', 'exists:teams,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
        ]);

        $validated['position'] = 'student';
        Player::create($validated);

        return redirect()->route('players.index')
            ->with('success', __('Estudiante registrado en Tensor Academy.'));
    }

    public function show(Player $player)
    {
        $player->load(['team.category', 'course.category', 'user.images']);

        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        $teams = Team::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('players.edit', compact('player', 'teams', 'courses'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'age' => ['required', 'integer', 'min:14', 'max:100'],
            'nif' => ['required', 'string', 'max:30', Rule::unique('players', 'nif')->ignore($player->id)],
            'team_id' => ['nullable', 'exists:teams,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($player->image) {
                Storage::disk('public')->delete($player->image);
            }
            $validated['image'] = $request->file('image')->store('student_avatars', 'public');
        }

        $player->update($validated);

        return redirect()->route('players.index')
            ->with('success', __('Perfil del estudiante actualizado.'));
    }

    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()->route('players.index')
            ->with('success', __('Estudiante eliminado correctamente.'));
    }
}
