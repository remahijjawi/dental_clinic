@extends('layouts.app')

@php
    $ar = str_starts_with(app()->getLocale(), 'ar');
@endphp

@section('title', ($ar ? 'الإجراءات العلاجية' : 'Treatment Procedures') . ' | Dental Elite')

@section('content')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h2 class="fw-bold mb-1">{{ $ar ? 'الإجراءات العلاجية وخطواتها' : 'Treatment Procedures & Steps' }}</h2>
            <p class="text-muted mb-0">
                {{ $ar
                    ? 'حدّد لكل إجراء (مثل الزراعة) خطواته، ولكل خطوة سعر إن وُجد. اترك السعر فارغاً إذا الخطوة بدون سعر. التعديل هنا يؤثر على العلاجات الجديدة فقط.'
                    : 'Define the steps of each procedure (e.g. Implant) and an optional price per step. Leave the price empty for steps without a charge. Changes apply to newly added treatments only.' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- New procedure --}}
        <div class="card border-0 shadow-sm mb-4 procedure-card new-procedure">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-plus-circle me-1 gold-icon"></i>
                    {{ $ar ? 'إجراء جديد' : 'New Procedure' }}
                </h5>

                <form action="{{ route('procedures.store') }}" method="POST" class="procedure-form">
                    @csrf
                    @include('procedures.partials.fields', ['procedure' => null, 'ar' => $ar])

                    <button type="submit" class="btn btn-gold px-4 mt-2">
                        <i class="fas fa-save me-1"></i> {{ $ar ? 'إضافة الإجراء' : 'Add Procedure' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Existing procedures --}}
        <div class="row g-4">
            @foreach ($procedures as $procedure)
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100 procedure-card {{ $procedure->is_active ? '' : 'inactive' }}">
                        <div class="card-body p-4">

                            <form action="{{ route('procedures.update', $procedure) }}" method="POST" class="procedure-form">
                                @csrf
                                @method('PUT')

                                @include('procedures.partials.fields', ['procedure' => $procedure, 'ar' => $ar])

                                <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                            id="active-{{ $procedure->id }}" {{ $procedure->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active-{{ $procedure->id }}">
                                            {{ $ar ? 'يظهر للأطباء' : 'Visible to doctors' }}
                                        </label>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" form="delete-procedure-{{ $procedure->id }}"
                                            class="btn btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        <button type="submit" class="btn btn-gold px-4">
                                            <i class="fas fa-save me-1"></i> {{ $ar ? 'حفظ' : 'Save' }}
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <form id="delete-procedure-{{ $procedure->id }}"
                                action="{{ route('procedures.destroy', $procedure) }}" method="POST"
                                onsubmit="return confirm('{{ $ar ? 'حذف هذا الإجراء؟ خطط المرضى الحالية لن تتأثر.' : 'Delete this procedure? Existing patient plans are not affected.' }}');">
                                @csrf
                                @method('DELETE')
                            </form>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Template for a new step row --}}
    <template id="step-row-template">
        @include('procedures.partials.step-row', ['index' => '__INDEX__', 'step' => null, 'ar' => $ar])
    </template>
@endsection

@push('styles')
    <style>
        .procedure-card {
            border: 1px solid #e7dfd2 !important;
            border-radius: 16px;
        }

        .procedure-card.inactive {
            opacity: .65;
        }

        .new-procedure {
            background: #fffdf8;
        }

        .gold-icon {
            color: #B99A62;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d9ad62, #a96b12);
            color: #fff;
            border: 0;
            font-weight: 700;
        }

        .btn-gold:hover {
            color: #fff;
            opacity: .92;
        }

        .step-row .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f3ead9;
            color: #9a6b24;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-row .price-input {
            max-width: 140px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const template = document.getElementById('step-row-template').innerHTML;
            let counter = 1000;

            function renumber(list) {
                list.querySelectorAll('.step-row').forEach(function(row, index) {
                    row.querySelector('.step-number').textContent = index + 1;
                });
            }

            document.querySelectorAll('.procedure-form').forEach(function(form) {
                const list = form.querySelector('.steps-list');

                form.querySelector('.add-step').addEventListener('click', function() {
                    list.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', counter++));
                    renumber(list);
                    list.querySelector('.step-row:last-child input[type="text"]').focus();
                });

                list.addEventListener('click', function(event) {
                    const button = event.target.closest('.remove-step');
                    if (!button) return;

                    button.closest('.step-row').remove();
                    renumber(list);
                });
            });
        });
    </script>
@endpush
