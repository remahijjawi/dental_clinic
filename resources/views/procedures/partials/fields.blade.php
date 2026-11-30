<div class="mb-3">
    <label class="form-label fw-semibold">{{ $ar ? 'اسم الإجراء' : 'Procedure name' }}</label>
    <input type="text" name="name" class="form-control form-control-lg" required maxlength="150"
        value="{{ $procedure?->name }}" placeholder="{{ $ar ? 'مثال: زراعة' : 'e.g. Implant' }}">
</div>

<label class="form-label fw-semibold">
    {{ $ar ? 'الخطوات (بالترتيب)' : 'Steps (in order)' }}
</label>

<div class="steps-list">
    @if ($procedure)
        @foreach ($procedure->steps as $index => $step)
            @include('procedures.partials.step-row', ['index' => $index, 'step' => $step, 'ar' => $ar])
        @endforeach
    @else
        @include('procedures.partials.step-row', ['index' => 0, 'step' => null, 'ar' => $ar])
    @endif
</div>

<button type="button" class="btn btn-sm btn-outline-secondary add-step mb-2">
    <i class="fas fa-plus me-1"></i> {{ $ar ? 'إضافة خطوة' : 'Add step' }}
</button>
