<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

abstract class Controller
{
    /** Branches the signed-in person can choose from. Empty for people who belong to one branch. */
    protected function branchChoices(): Collection
    {
        $user = auth()->user();

        return $user->branch_id ? collect() : Branch::query()
            ->when(! $user->hasRole('super-admin', 'web'), fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->orderBy('name')->get();
    }

    /** The person's own branch, or the one an owner picked on the screen (branch_id). */
    protected function workingBranch(Request $request): Branch
    {
        if ($request->user()->branch_id) {
            return Branch::findOrFail($request->user()->branch_id);
        }
        $choices = $this->branchChoices();
        $branch = $request->filled('branch_id') ? $choices->firstWhere('id', $request->integer('branch_id'))
            : ($choices->count() === 1 ? $choices->first() : null);
        abort_if(! $branch, 422, 'Please choose a branch first.');

        return $branch;
    }
}
