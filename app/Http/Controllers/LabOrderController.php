<?php
namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Models\Laboratory;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LabOrderController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $query = LabOrder::where('clinic_id', $clinicId)
            ->with(['patient', 'laboratory', 'labInvoice']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('work_type', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('patient_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('laboratory', function ($labQuery) use ($search) {
                        $labQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest('order_date')
            ->paginate(15)
            ->withQueryString();

        return view('lab-orders.index', compact('orders'));
    }

    public function create()
    {
        $clinicId = auth()->user()->clinic_id;

        $patients = Patient::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $laboratories = Laboratory::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('lab-orders.create', compact('patients', 'laboratories'));
    }

    public function store(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $validated = $request->validate([
            'patient_id' => [
                'required',
                Rule::exists('patients', 'id')
                    ->where('clinic_id', $clinicId)
                    ->where('is_active', true),
            ],

            'laboratory_id' => [
                'required',
                Rule::exists('laboratories', 'id')
                    ->where('clinic_id', $clinicId)
                    ->where('is_active', true),
            ],

            'work_type' => ['required', 'string', 'max:255'],
            'order_date' => ['required', 'date'],

            'expected_delivery_date' => [
                'nullable',
                'date',
                'after_or_equal:order_date',
            ],

            'price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $order = DB::transaction(function () use ($validated, $clinicId) {

            Clinic::whereKey($clinicId)
                ->lockForUpdate()
                ->firstOrFail();

            $lastId = LabOrder::where('clinic_id', $clinicId)
                ->lockForUpdate()
                ->max('id');

            $nextNumber = ((int) $lastId) + 1;

            $orderNumber = 'LAB-' . str_pad(
                $nextNumber,
                6,
                '0',
                STR_PAD_LEFT
            );

            return LabOrder::create([
                'clinic_id' => $clinicId,
                'patient_id' => $validated['patient_id'],
                'laboratory_id' => $validated['laboratory_id'],
                'order_number' => $orderNumber,
                'work_type' => $validated['work_type'],
                'order_date' => $validated['order_date'],
                'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
                'received_date' => null,
                'price' => $validated['price'],
                'status' => 'new',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('lab-orders.show', $order)
            ->with('success', 'Laboratory order created successfully.');
    }

    public function show($id)
    {
        $order = $this->getClinicOrder($id);

        $order->load([
            'patient',
            'laboratory',
            'labInvoice.payments',
        ]);

        return view('lab-orders.show', compact('order'));
    }

    public function edit($id)
    {
        $clinicId = auth()->user()->clinic_id;

        $order = $this->getClinicOrder($id);

        $patients = Patient::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $laboratories = Laboratory::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('lab-orders.edit', compact(
            'order',
            'patients',
            'laboratories'
        ));
    }

    public function update(Request $request, $id)
    {
        $clinicId = auth()->user()->clinic_id;

        $order = $this->getClinicOrder($id);

        $validated = $request->validate([
            'patient_id' => [
                'required',
                Rule::exists('patients', 'id')
                    ->where('clinic_id', $clinicId)
                    ->where('is_active', true),
            ],

            'laboratory_id' => [
                'required',
                Rule::exists('laboratories', 'id')
                    ->where('clinic_id', $clinicId)
                    ->where('is_active', true),
            ],

            'work_type' => ['required', 'string', 'max:255'],
            'order_date' => ['required', 'date'],

            'expected_delivery_date' => [
                'nullable',
                'date',
                'after_or_equal:order_date',
            ],

            'price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $order->update([
            'patient_id' => $validated['patient_id'],
            'laboratory_id' => $validated['laboratory_id'],
            'work_type' => $validated['work_type'],
            'order_date' => $validated['order_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
            'price' => $validated['price'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('lab-orders.show', $order)
            ->with('success', 'Laboratory order updated successfully.');
    }

    /**
     * Update order status directly from the orders list.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['new', 'in_progress', 'ready', 'received']),
            ],
        ]);

        $order = $this->getClinicOrder($id);

        $data = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'received' && !$order->received_date) {
            $data['received_date'] = now()->toDateString();
        }

        $order->update($data);

        return redirect()
            ->route('lab-orders.index', request()->only('search', 'status'))
            ->with('success', 'Order status updated successfully.');
    }

    public function destroy($id)
    {
        $order = $this->getClinicOrder($id);

        if ($order->labInvoice()->exists()) {
            return redirect()
                ->route('lab-orders.index')
                ->with('error', 'This order cannot be deleted because it has an associated invoice.');
        }

        $order->delete();

        return redirect()
            ->route('lab-orders.index')
            ->with('success', 'Laboratory order deleted successfully.');
    }

    private function getClinicOrder($id)
    {
        return LabOrder::where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);
    }
}
