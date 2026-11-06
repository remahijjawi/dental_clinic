
@extends('layouts.app')

@section('content')

<style>
    .lab-page {
        padding: 25px;
        color: #263449;
    }

    .lab-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .lab-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .lab-header p {
        color: #8490a3;
        margin: 0;
    }

    .lab-add-btn {
        background: #c6a45c;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s;
    }

    .lab-add-btn:hover {
        background: #ad8b45;
        color: white;
    }

    .lab-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .lab-stat-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .lab-stat-card span {
        color: #8993a4;
        font-size: 13px;
    }

    .lab-stat-card h3 {
        color: #172b4d;
        font-size: 27px;
        font-weight: 700;
        margin: 8px 0 0;
    }

    .lab-stat-icon {
        color: #c6a45c;
        font-size: 22px;
        margin-bottom: 10px;
    }

    .lab-table-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .lab-table-card h5 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .lab-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .lab-table th {
        background: #f7f8fa;
        color: #657187;
        font-size: 13px;
        font-weight: 600;
        padding: 14px;
        text-align: start;
        white-space: nowrap;
    }

    .lab-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f0f1f4;
        color: #46536a;
        font-size: 13px;
        vertical-align: middle;
    }

    .lab-table tr:last-child td {
        border-bottom: none;
    }

    .lab-name {
        color: #172b4d;
        font-weight: 700;
    }

    .lab-phone {
        direction: ltr;
        display: inline-block;
    }

    .lab-status {
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .lab-active {
        background: #e8f6ee;
        color: #26834d;
    }

    .lab-inactive {
        background: #fcebec;
        color: #c04a50;
    }

    .lab-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin: 2px;
    }

    .lab-view {
        background: #eaf1fb;
        color: #315d98;
    }

    .lab-edit {
        background: #fff5df;
        color: #a77b20;
    }

    .lab-delete {
        background: #fcebec;
        color: #c04a50;
    }

    .lab-empty {
        text-align: center;
        padding: 55px 15px;
        color: #8993a4;
    }

    .lab-empty i {
        font-size: 40px;
        color: #c6a45c;
        margin-bottom: 15px;
    }

    .lab-pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .lab-page {
            padding: 15px;
        }

        .lab-header {
            align-items: flex-start;
        }

        .lab-add-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="lab-page">

    {{-- Page Header --}}
    <div class="lab-header">
        <div>
            <h2>
                <i class="fas fa-flask me-2" style="color:#c6a45c;"></i>
                {{ app()->getLocale() == 'ar' ? 'إدارة المختبرات' : 'Laboratories Management' }}
            </h2>

            <p>
                {{ app()->getLocale() == 'ar'
                    ? 'إدارة بيانات المختبرات ومعلومات التواصل وطلبات العمل'
                    : 'Manage laboratories, contact information and lab orders' }}
            </p>
        </div>

        <a href="{{ route('laboratories.create') }}" class="lab-add-btn">
            <i class="fas fa-plus me-1"></i>
            {{ app()->getLocale() == 'ar' ? 'إضافة مختبر جديد' : 'Add New Laboratory' }}
        </a>
    </div>

    {{-- Statistics --}}
    <div class="lab-stats">

        <div class="lab-stat-card">
            <div class="lab-stat-icon">
                <i class="fas fa-flask"></i>
            </div>
            <span>{{ app()->getLocale() == 'ar' ? 'إجمالي المختبرات' : 'Total Laboratories' }}</span>
            <h3>{{ $laboratories->total() }}</h3>
        </div>

        <div class="lab-stat-card">
            <div class="lab-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <span>{{ app()->getLocale() == 'ar' ? 'المختبرات النشطة' : 'Active Laboratories' }}</span>
            <h3>{{ $laboratories->getCollection()->where('is_active', true)->count() }}</h3>
        </div>

        <div class="lab-stat-card">
            <div class="lab-stat-icon">
                <i class="fas fa-file-medical"></i>
            </div>
            <span>{{ app()->getLocale() == 'ar' ? 'طلبات المختبرات المعروضة' : 'Orders on This Page' }}</span>
            <h3>{{ $laboratories->sum('lab_orders_count') }}</h3>
        </div>

    </div>

    {{-- Laboratories Table --}}
    <div class="lab-table-card">

        <h5>
            <i class="fas fa-list me-2" style="color:#c6a45c;"></i>
            {{ app()->getLocale() == 'ar' ? 'قائمة المختبرات' : 'Laboratories List' }}
        </h5>

        @if($laboratories->count() > 0)

            <div class="table-responsive">
                <table class="lab-table">

                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() == 'ar' ? 'اسم المختبر' : 'Laboratory Name' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'الشخص المسؤول' : 'Contact Person' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'رقم الهاتف' : 'Phone' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'المدينة' : 'City' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'الطلبات' : 'Orders' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() == 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($laboratories as $laboratory)
                            <tr>

                                <td>
                                    <span class="lab-name">{{ $laboratory->name }}</span>
                                </td>

                                <td>{{ $laboratory->contact_person ?: '—' }}</td>

                                <td>
                                    <span class="lab-phone">{{ $laboratory->phone }}</span>
                                </td>

                                <td>{{ $laboratory->city ?: '—' }}</td>

                                <td>
                                    <strong>{{ $laboratory->lab_orders_count }}</strong>
                                </td>

                                <td>
                                    @if($laboratory->is_active)
                                        <span class="lab-status lab-active">
                                            {{ app()->getLocale() == 'ar' ? 'نشط' : 'Active' }}
                                        </span>
                                    @else
                                        <span class="lab-status lab-inactive">
                                            {{ app()->getLocale() == 'ar' ? 'غير نشط' : 'Inactive' }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('laboratories.show', $laboratory->id) }}"
                                       class="lab-action lab-view"
                                       title="{{ app()->getLocale() == 'ar' ? 'عرض' : 'View' }}">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('laboratories.edit', $laboratory->id) }}"
                                       class="lab-action lab-edit"
                                       title="{{ app()->getLocale() == 'ar' ? 'تعديل' : 'Edit' }}">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('laboratories.destroy', $laboratory->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('{{ app()->getLocale() == 'ar' ? 'هل أنت متأكد من حذف المختبر؟' : 'Are you sure you want to delete this laboratory?' }}')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="lab-action lab-delete"
                                                title="{{ app()->getLocale() == 'ar' ? 'حذف' : 'Delete' }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="lab-pagination">
                {{ $laboratories->links() }}
            </div>

        @else

            <div class="lab-empty">
                <i class="fas fa-flask d-block"></i>

                <h5>
                    {{ app()->getLocale() == 'ar' ? 'لا توجد مختبرات حتى الآن' : 'No Laboratories Yet' }}
                </h5>

                <p>
                    {{ app()->getLocale() == 'ar'
                        ? 'ابدئي بإضافة أول مختبر إلى قائمة المختبرات.'
                        : 'Start by adding your first laboratory.' }}
                </p>

                <a href="{{ route('laboratories.create') }}" class="lab-add-btn d-inline-block mt-2">
                    <i class="fas fa-plus me-1"></i>
                    {{ app()->getLocale() == 'ar' ? 'إضافة مختبر' : 'Add Laboratory' }}
                </a>
            </div>

        @endif

    </div>

</div>

@endsection
