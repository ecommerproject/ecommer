@once
<style>
    .inv-container-inner {
        font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif !important;
        color: #10291f !important;
        background: #ffffff !important;
        padding: 28px 32px !important;
        border-radius: 16px !important;
        border-top: 5px solid #10291f !important;
        font-variant-numeric: tabular-nums;
    }
    .inv-head-row {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        gap: 24px !important;
        margin-bottom: 22px !important;
    }
    .inv-brand-logo-wrap {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        margin-bottom: 10px !important;
    }
    .inv-brand-logo-img {
        border-radius: 12px !important;
        border: 1px solid rgba(16, 41, 31, 0.1) !important;
        padding: 4px !important;
        background: #f8faf9 !important;
    }
    .inv-brand-title {
        font-size: 1.45rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
        color: #10291f !important;
        margin: 0 !important;
    }
    .inv-store-info {
        font-size: 0.82rem !important;
        color: #64748b !important;
        line-height: 1.65 !important;
    }
    .inv-phone-highlight {
        color: #10291f !important;
        font-weight: 700 !important;
    }
    .inv-head-meta {
        min-width: 260px !important;
    }
    .inv-title-badge {
        background: linear-gradient(135deg, #10291f 0%, #1b4634 100%) !important;
        border: 1px solid rgba(229, 179, 90, 0.45) !important;
        border-radius: 14px !important;
        padding: 12px 20px !important;
        text-align: center !important;
        margin-bottom: 10px !important;
        box-shadow: 0 8px 20px rgba(16, 41, 31, 0.14) !important;
    }
    .inv-badge-main {
        color: #ffffff !important;
        font-size: 1.15rem !important;
        font-weight: 700 !important;
    }
    .inv-badge-sub {
        color: #e5b35a !important;
        font-size: 0.68rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.16em !important;
        margin-top: 2px !important;
    }
    .inv-meta-card {
        background: #f7faf8 !important;
        border: 1px solid rgba(16, 41, 31, 0.08) !important;
        border-radius: 14px !important;
        padding: 12px 16px !important;
    }
    .meta-card-line {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 3px 0 !important;
        font-size: 0.82rem !important;
    }
    .m-lbl {
        color: #64748b !important;
    }
    .m-val {
        color: #10291f !important;
        font-weight: 600 !important;
    }
    .inv-decor-divider {
        height: 1px !important;
        background: linear-gradient(90deg, rgba(16, 41, 31, 0.18), rgba(201, 156, 77, 0.45), rgba(16, 41, 31, 0.05)) !important;
        margin: 18px 0 !important;
        border: none !important;
    }
    .inv-box-card {
        background: #f7faf8 !important;
        border: 1px solid rgba(16, 41, 31, 0.08) !important;
        border-radius: 14px !important;
        overflow: hidden !important;
    }
    .inv-box-header {
        background: rgba(16, 41, 31, 0.04) !important;
        padding: 10px 16px !important;
        border-bottom: 1px solid rgba(16, 41, 31, 0.07) !important;
        font-size: 0.8rem !important;
        color: #10291f !important;
    }
    .inv-box-body {
        padding: 14px 16px !important;
        font-size: 0.84rem !important;
    }
    .box-lbl {
        color: #64748b !important;
        margin-right: 6px !important;
    }
    .box-val {
        color: #10291f !important;
    }
    .inv-table-frame {
        border-radius: 14px !important;
        overflow: hidden !important;
        border: 1px solid rgba(16, 41, 31, 0.09) !important;
        margin-bottom: 20px !important;
    }
    .inv-official-table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    .inv-official-table thead th {
        background: #10291f !important;
        color: #ffffff !important;
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        padding: 12px 14px !important;
        letter-spacing: 0.02em !important;
    }
    .inv-official-table tbody td {
        padding: 13px 14px !important;
        font-size: 0.85rem !important;
        border-bottom: 1px solid rgba(16, 41, 31, 0.06) !important;
        color: #10291f !important;
    }
    .inv-official-table tbody tr:last-child td {
        border-bottom: none !important;
    }
    .inv-calc-section {
        display: flex !important;
        justify-content: space-between !important;
        gap: 24px !important;
        margin-bottom: 22px !important;
    }
    .inv-policy-alert {
        background: #fbfaf7 !important;
        border: 1px solid rgba(201, 156, 77, 0.35) !important;
        border-left: 3.5px solid #c99c4d !important;
        border-radius: 10px !important;
        padding: 12px 14px !important;
        font-size: 0.78rem !important;
        color: #475569 !important;
        line-height: 1.55 !important;
    }
    .inv-calc-totals {
        min-width: 270px !important;
        background: #f7faf8 !important;
        border: 1px solid rgba(16, 41, 31, 0.09) !important;
        border-radius: 14px !important;
        padding: 14px 18px !important;
    }
    .calc-line {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 4px 0 !important;
        font-size: 0.84rem !important;
    }
    .calc-divider {
        height: 1px !important;
        background: rgba(16, 41, 31, 0.1) !important;
        margin: 6px 0 !important;
    }
    .grand-total-usd .calc-val {
        font-size: 1.25rem !important;
        font-weight: 800 !important;
        color: #10291f !important;
    }
    .inv-paid-seal-stamp {
        margin-top: 12px !important;
        border: 1.5px dashed #16a34a !important;
        background: #f0fdf4 !important;
        border-radius: 10px !important;
        padding: 8px 12px !important;
        text-align: center !important;
    }
    .seal-mark {
        display: block !important;
        font-size: 0.95rem !important;
        font-weight: 800 !important;
        letter-spacing: 0.14em !important;
        color: #15803d !important;
    }
    .seal-khmer {
        display: block !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        color: #166534 !important;
    }
    .seal-date {
        display: block !important;
        font-size: 0.7rem !important;
        color: #15803d !important;
    }
    .inv-bottom-note {
        border-top: 1px solid rgba(16, 41, 31, 0.09) !important;
        padding-top: 14px !important;
        text-align: center !important;
        font-size: 0.8rem !important;
        color: #64748b !important;
    }
    .inv-bottom-note .thank-msg {
        color: #10291f !important;
        font-weight: 700 !important;
        margin-bottom: 3px !important;
    }
</style>
@endonce
@php
    $isCod = $order->payment_method === 'Cash on Delivery (COD)';
    $rawAddr = trim((string) ($order->shipping_address ?? ''));
    // Deduplicate repeated province segments in legacy addresses.
    $addrParts = array_values(array_unique(array_filter(array_map('trim', explode(',', $rawAddr)))));
    $cleanAddr = implode(', ', $addrParts);
@endphp
<div class="inv-container-inner">
    <!-- Invoice Top Header -->
    <div class="inv-head-row">
        <div class="inv-head-brand">
            <div class="inv-brand-logo-wrap">
                <img src="{{ asset('images/logo-icon.svg') }}" alt="Collection Trend" width="42" height="42" class="inv-brand-logo-img">
                <div class="inv-brand-names">
                    <h2 class="inv-brand-title">{{ $settings['store_name_en'] ?? 'Collection Trend' }}</h2>
                </div>
            </div>
            <div class="inv-store-info">
                <div class="inv-info-item">
                    <span>រាជធានីភ្នំពេញ, កម្ពុជា • <span class="inv-phone-highlight">{{ $settings['contact_phone'] ?? '071 450 4547' }}</span></span>
                </div>
                <div class="inv-info-item">
                    <span>{{ $settings['contact_email'] ?? 'contact@collectiontrend.com' }}</span>
                </div>
            </div>
        </div>

        <div class="inv-head-meta">
            <div class="inv-title-badge">
                <div class="inv-badge-main">វិក្កយបត្រ</div>
                <div class="inv-badge-sub">OFFICIAL INVOICE</div>
            </div>
            <div class="inv-meta-card">
                <div class="meta-card-line">
                    <span class="m-lbl">លេខវិក្កយបត្រ:</span>
                    <strong class="m-val text-ord">#{{ $order->order_number }}</strong>
                </div>
                <div class="meta-card-line">
                    <span class="m-lbl">កាលបរិច្ឆេទ:</span>
                    <span class="m-val">{{ $order->created_at ? $order->created_at->format('d/m/Y · h:i A') : date('d/m/Y · h:i A') }}</span>
                </div>
                <div class="meta-card-line">
                    <span class="m-lbl">វិធីទូទាត់:</span>
                    <span class="m-val font-semibold">{{ $order->payment_method }}</span>
                </div>
                <div class="meta-card-line">
                    <span class="m-lbl">ស្ថានភាព:</span>
                    @if($order->payment_status === 'paid')
                        <span class="m-status-pill is-paid">PAID (បានទូទាត់)</span>
                    @elseif($isCod)
                        <span class="m-status-pill is-unpaid">COD (ទូទាត់ពេលដឹក)</span>
                    @else
                        <span class="m-status-pill is-unpaid">Pending (រង់ចាំទូទាត់)</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Divider Strip -->
    <div class="inv-decor-divider"></div>

    <!-- Compact Customer Info -->
    <div class="inv-box-card" style="margin-bottom: 16px;">
        <div class="inv-box-header" style="display: flex; justify-content: space-between; align-items: center;">
            <strong>ព័ត៌មានអតិថិជន (CUSTOMER)</strong>
            <span class="badge-order-st">{{ ucfirst($order->order_status) }}</span>
        </div>
        <div class="inv-box-body" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px 20px;">
            <div class="box-row">
                <span class="box-lbl">ឈ្មោះ៖</span>
                <strong class="box-val">{{ $order->customer_name }}</strong>
            </div>
            <div class="box-row">
                <span class="box-lbl">ទូរស័ព្ទ៖</span>
                <strong class="box-val text-phone">{{ $order->customer_phone }}</strong>
            </div>
            <div class="box-row" style="grid-column: 1 / -1;">
                <span class="box-lbl">អាសយដ្ឋាន៖</span>
                <span class="box-val">{{ $cleanAddr ?: 'Phnom Penh, Cambodia' }}</span>
            </div>
            @if($order->notes)
                <div class="box-row" style="grid-column: 1 / -1;">
                    <span class="box-lbl">ចំណាំ៖</span>
                    <span class="box-val italic">"{{ $order->notes }}"</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <div class="inv-table-frame">
        <table class="inv-official-table">
            <thead>
                <tr>
                    <th class="col-num">#</th>
                    <th class="col-desc">ទំនិញ (Item)</th>
                    <th class="col-qty">ចំនួន</th>
                    <th class="col-price">តម្លៃរាយ</th>
                    <th class="col-tot">សរុប</th>
                </tr>
            </thead>
            <tbody>
                @if(is_array($order->items) && count($order->items) > 0)
                    @foreach ($order->items as $idx => $item)
                        <tr>
                            <td class="col-num">{{ $idx + 1 }}</td>
                            <td class="col-desc">
                                <div class="item-name-wrap">
                                    <span class="item-name-txt">{!! html_entity_decode($item['name']) !!}</span>
                                </div>
                            </td>
                            <td class="col-qty"><strong>{{ $item['quantity'] ?? 1 }}</strong></td>
                            <td class="col-price">${{ number_format((float) ($item['price'] ?? 0), 2) }}</td>
                            <td class="col-tot"><strong>${{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1)), 2) }}</strong></td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 18px; color: #64748b;">
                            មិនមានមុខទំនិញ
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Compact Calculation Row -->
    <div class="inv-calc-section" style="align-items: center;">
        <div class="inv-calc-memo">
            <div class="inv-policy-alert" style="margin: 0;">
                <div class="policy-txt">
                    <strong>ចំណាំ៖</strong> សូមរក្សាទុកវិក្កយបត្រនេះសម្រាប់ប្តូរទំនិញក្នុងរយៈពេល <strong>៧ ថ្ងៃ</strong> (ករណីមានបញ្ហាបច្ចេកទេស)។
                </div>
            </div>
        </div>

        <!-- Right Calculation Summary -->
        <div class="inv-calc-totals">
            <div class="calc-line">
                <span class="calc-lbl">សរុបរង (Subtotal):</span>
                <strong class="calc-val">${{ number_format($order->total_amount, 2) }}</strong>
            </div>
            <div class="calc-divider"></div>
            <div class="calc-line grand-total-usd">
                <span class="calc-lbl">សរុបរួម (Total):</span>
                <strong class="calc-val text-primary-sum">${{ number_format($order->total_amount, 2) }}</strong>
            </div>
            <div class="calc-line grand-total-khr">
                <span class="calc-lbl">គិតជាប្រាក់រៀល (KHR):</span>
                <strong class="calc-val text-khr-sum">≈ {{ number_format($totalKhr) }} ៛</strong>
            </div>

            @if($order->payment_status === 'paid')
                <div class="inv-paid-seal-stamp">
                    <div class="seal-inner">
                        <span class="seal-mark">PAID</span>
                        <span class="seal-khmer">បានទូទាត់រួចរាល់</span>
                        <span class="seal-date">{{ $order->created_at ? $order->created_at->format('d M Y') : date('d M Y') }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Compact Footer Strip -->
    <div class="inv-bottom-note">
        <div class="thank-msg">សូមអរគុណសម្រាប់ការទិញទំនិញពី {{ $settings['store_name_en'] ?? 'Collection Trend' }}</div>
        <div class="contact-msg">ទំនាក់ទំនង៖ <strong>{{ $settings['contact_phone'] ?? '071 450 4547' }}</strong> · {{ $settings['contact_email'] ?? 'contact@collectiontrend.com' }}</div>
    </div>
</div>
