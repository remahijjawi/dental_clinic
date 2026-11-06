<?php
namespace App\Http\Controllers;

use App\Models\Laboratory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaboratoryController extends Controller
{
    /**
     * Display all laboratories belonging to the clinic.
     */
    public function index()
    {
        $clinicId = auth()->user()->clinic_id;

        $laboratories = Laboratory::where('clinic_id', $clinicId)
            ->withCount('labOrders')
            ->latest()
            ->paginate(12);

        return view('laboratories.index', compact('laboratories'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('laboratories.create');
    }

    /**
     * Store a new laboratory.
     */
    public function store(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => 'nullable|url|max:255',
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'location_url' => ['nullable', 'url', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['clinic_id'] = $clinicId;
        $validated['is_active'] = $request->boolean('is_active', true);

        Laboratory::create($validated);

        return redirect()
            ->route('laboratories.index')
            ->with('success', 'Laboratory added successfully.');
    }

    /**
     * Display laboratory details.
     */
    public function show($id)
    {
        $laboratory = $this->getClinicLaboratory($id);

        $laboratory->load([
            'labOrders.patient',
        ]);

        return view('laboratories.show', compact('laboratory'));
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $laboratory = $this->getClinicLaboratory($id);

        return view('laboratories.edit', compact('laboratory'));
    }

    /**
     * Update laboratory information.
     */
    public function update(Request $request, $id)
    {
        $laboratory = $this->getClinicLaboratory($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'location_url' => ['nullable', 'url', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $laboratory->update($validated);

        return redirect()
            ->route('laboratories.index')
            ->with('success', 'Laboratory updated successfully.');
    }

    /**
     * Delete a laboratory.
     */
    public function destroy($id)
    {
        $laboratory = $this->getClinicLaboratory($id);

        if ($laboratory->labOrders()->exists()) {
            return redirect()
                ->route('laboratories.index')
                ->with('error', 'This laboratory cannot be deleted because it has existing orders.');
        }

        $laboratory->delete();

        return redirect()
            ->route('laboratories.index')
            ->with('success', 'Laboratory deleted successfully.');
    }

    /**
     * Get a laboratory belonging to the authenticated clinic.
     */
    private function getClinicLaboratory($id)
    {
        return Laboratory::where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);
    }
}
