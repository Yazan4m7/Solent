@push('theme-scopes') delivery-delivery-view-voucher @endpush


@extends('layouts.app', ['pageSlug' => 'View ' . $voucher])

@section('content')
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


@php
    $voucherDate = $case->getRawOriginal('initial_delivery_date');
    $voucherTone = $case->actual_delivery_date || $case->delivered_to_client ? 'success' : ($voucherDate && \Carbon\Carbon::parse($voucherDate)->isPast() ? 'danger' : 'warning');
    $voucherStatus = __('workspace.' . ['success' => 'delivered', 'danger' => 'overdue', 'warning' => 'pending'][$voucherTone]);
    $voucherRows = [
        ['icon' => 'fa-regular fa-calendar', 'label' => __('workspace.scheduled'), 'value' => $voucherDate, 'ltr' => true],
        ['icon' => 'fa-solid fa-hashtag', 'label' => __('workspace.case_id'), 'value' => $case->case_id ?: $case->id, 'ltr' => true],
        ['icon' => 'fa-solid fa-user-doctor', 'label' => __('workspace.doctor'), 'value' => $case->client?->name],
        ['icon' => 'fa-solid fa-box', 'label' => __('workspace.jobs'), 'value' => number_format($case->jobs->count()), 'ltr' => true],
    ];
@endphp
<x-detail-heading icon="fa-solid fa-truck" :label="__('workspace.delivery')" :title="$case->patient_name ?: ($case->case_id ?: $case->id)"
    :status="$voucherStatus" :tone="$voucherTone" :facts="array_slice($voucherRows, 0, 3)">
    <a class="btn btn-secondary" href="{{ route('view-case', $case->id) }}">{{ __('workspace.view_case') }}</a>
</x-detail-heading>
@if ($voucherTone === 'danger')
    <x-record-alert :title="__('workspace.overdue_case')" :message="__('workspace.overdue_hint')" />
@endif
<div class="solent-detail-layout">
    <div class="solent-detail-main">
<div class="row voucher-page">
    <?php
        $voucherBrandName = $brandingName ?? config('branding.defaults.name', 'Solent');
        $voucherBrandLogo = asset($brandingLogoPath ?? config('branding.defaults.logo_path'));
        $voucherContact = data_get($brandingSettings ?? null, 'copy.contact');
    ?>
    <div class="col-md-12">
        <div class="receipt-container">
            <!-- Header -->
            <div class="header">
                <img src="<?php echo e($voucherBrandLogo); ?>" alt="<?php echo e($voucherBrandName); ?> Dental Laboratory Logo">
                <h1><?php echo e($voucherBrandName); ?> Dental Laboratory</h1>

                <?php if($voucherContact): ?>
                    <p style="margin-top: 5px;" class="su-a114530036"><?php echo e($voucherContact); ?></p>
                <?php endif; ?>
            </div>

            <!-- Voucher Title -->
            <div class="voucher-title">Receipt Voucher | سند استلام</div>

            <!-- Case Information -->
            <div class="info-row">
                <div><span class="label">Dentist:</span> <?php echo e($case->client->name); ?></div>
                <div class="value"><span class="label">Date:</span> <?php echo e(now()->format('Y-m-d H:i')); ?></div>
            </div>
            <div class="info-row">
                <div><span class="label">Patient:</span> <?php echo e($case->patient_name); ?></div>
                <div class="value"><span class="label">Case ID:</span> <?php echo e($case->case_id); ?></div>
            </div>

            <!-- Jobs Table -->
            <div class="table-container">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Type</th>
                        <th>Material</th>
                        <th>Color</th>
                        <th>Style</th>
                        <th>Quantity</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; ?>
                    <?php $__currentLoopData = $case->jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td  class="su-65f9d5a3d9"><?php echo e($i); ?></td>
                        <td><?php echo e($job->jobType->name ?? '-'); ?></td>
                        <td><?php echo e($job->material->name ?? '-'); ?></td>
                        <td  class="su-65f9d5a3d9"><?php echo e($job->color == 0 ? 'None' : $job->color); ?></td>
                        <td><?php echo e($job->style ?? '-'); ?></td>
                        <td  class="su-65f9d5a3d9"><?php echo e($job->unit_num ? count(explode(',', $job->unit_num)) : 0); ?></td>
                    </tr>
                        <?php $i++; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                    <?php for($j = $i; $j <= 5; $j++): ?>
                    <tr>
                        <td  class="su-65f9d5a3d9"><?php echo e($j); ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <!-- Signature Section -->
            <div class="signature-section">
                <div class="signature-row">
                    <div>
                        <span class="label">Received By:</span>
                        <span class="signature-line"></span>
                    </div>
                    <div  class="su-30489cbd39">
                        <span class="label">Stamp / Signature:</span>
                        <span class="signature-line"></span>
                    </div>
                </div>

                <div class="footer-note">
                    Thank you for choosing <?php echo e($voucherBrandName); ?> Dental Lab
                </div>
            </div>
        </div>
    </div>
</div>

    </div>
    <x-detail-rail :status="$voucherStatus" :tone="$voucherTone" :rows="$voucherRows">
        <div class="solent-action-tiles print-button-container">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i>
                {{ __('workspace.print_voucher') }}
            </button>
            <a href="{{ route('case.box-sticker', $case->id) }}" target="_blank" rel="noopener"><i class="fa-solid fa-tag" aria-hidden="true"></i>{{ trans('ui.dom')['Print Box Sticker'] ?? 'Print Box Sticker' }}</a>
        </div>
        @if (auth()->user()->is_admin || Cache::get('user' . auth()->id())?->contains('permission_id', 109))
            <div class="solent-action-rows">
                <a href="{{ route('delivery-schedule') }}"><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ __('workspace.delivery_schedule') }}</a>
            </div>
        @endif
    </x-detail-rail>
</div>

@endsection
