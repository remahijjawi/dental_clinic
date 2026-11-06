<?php
namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\ToolUsage;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    /**
     * Display clinic inventory.
     */
    public function index()
    {
        $clinicId = auth()->user()->clinic_id;

        $tools = Tool::where('clinic_id', $clinicId)
            ->withCount('usages')
            ->latest()
            ->get();

        return view('inventory.index', compact('tools'));
    }

    /**
     * Store a new tool.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'purchase_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:purchase_date',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('inventory', 'public');
        }

        $validated['clinic_id'] = auth()->user()->clinic_id;
        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 2;

        Tool::create($validated);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Tool added successfully.');
    }

    /**
     * Update an existing tool.
     */
    public function update(Request $request, Tool $tool)
    {
        $this->ensureToolAccess($tool);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'purchase_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:purchase_date',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($tool->image) {
                Storage::disk('public')->delete($tool->image);
            }

            $validated['image'] = $request->file('image')
                ->store('inventory', 'public');
        }

        $tool->update($validated);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Tool updated successfully.');
    }

    /**
     * Delete a tool that has no usage history.
     */
    public function destroy(Tool $tool)
    {
        $this->ensureToolAccess($tool);

        if ($tool->usages()->exists()) {
            return back()->with(
                'error',
                'This tool has usage history and cannot be deleted.'
            );
        }

        if ($tool->image) {
            Storage::disk('public')->delete($tool->image);
        }

        $tool->delete();

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Tool deleted successfully.');
    }

    /**
     * Record tool usage for a patient and deduct stock.
     */
    public function storeUsage(Request $request, Patient $patient)
    {
        abort_unless(
            (int) $patient->clinic_id === (int) auth()->user()->clinic_id,
            403
        );

        $validated = $request->validate([
            'tool_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $patient) {

            $tool = Tool::where('clinic_id', auth()->user()->clinic_id)
                ->where('id', $validated['tool_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($tool->quantity < $validated['quantity']) {
                throw new \RuntimeException(
                    'The requested quantity is not available in stock.'
                );
            }

            ToolUsage::create([
                'clinic_id' => auth()->user()->clinic_id,
                'patient_id' => $patient->id,
                'tool_id' => $tool->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $tool->price,
                'used_at' => now(),
            ]);

            $tool->decrement('quantity', $validated['quantity']);
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Tool usage recorded successfully.');
    }

    /**
     * Ensure the tool belongs to the authenticated clinic.
     */
    private function ensureToolAccess(Tool $tool): void
    {
        abort_unless(
            (int) $tool->clinic_id === (int) auth()->user()->clinic_id,
            403
        );
    }
}
