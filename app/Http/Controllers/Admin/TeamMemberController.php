<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;


class TeamMemberController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::orderBy('display_order')->get();
        return view('admin.team.index', compact('teamMembers'));
    }

    public function create()
    {

           $roles = Role::all();
    return view('admin.team.create', compact('roles'));

    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'role_id' => 'nullable|exists:roles,id',
        'new_role' => 'nullable|string|max:255',
        'linkedin_url' => 'nullable|url',
        'twitter_url' => 'nullable|url',
        'display_order' => 'nullable|integer',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'position' => 'required|string|max:255',
    ]);

    // Si un nouveau rôle est fourni et non vide
    if (!empty($validated['new_role'])) {
        $role = Role::create(['nom' => $validated['new_role']]);
        $validated['role_id'] = $role->id;
    }

    unset($validated['new_role']); // On supprime pour éviter erreur d’insertion

    if ($request->hasFile('photo')) {
        $validated['photo'] = $request->file('photo')->store('team', 'public');
    }

    TeamMember::create($validated);

    return redirect()->route('admin.team.index')->with('success', 'Membre ajouté avec succès.');
}

public function edit(TeamMember $teamMember)
{
    $roles = Role::orderBy('nom')->get();
    return view('admin.team.edit', compact('teamMember', 'roles'));
}





    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'linkedin_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'display_order' => 'nullable|integer',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($teamMember->photo) {
                Storage::disk('public')->delete($teamMember->photo);
            }
            $validated['photo'] = $request->file('photo')->store('team', 'public');
        }

        $teamMember->update($validated);
        return redirect()->route('admin.team.index')->with('success', 'Membre mis à jour.');
    }

    public function destroy(TeamMember $teamMember)
    {
        if ($teamMember->photo) {
            Storage::disk('public')->delete($teamMember->photo);
        }
        $teamMember->delete();
        return redirect()->route('admin.team.index')->with('success', 'Membre supprimé.');
    }
}
