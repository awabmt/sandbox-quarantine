{{-- MERP Logo Component - Standard Design (Exact from Logo Image) --}}
@php
    $size = $size ?? 'default'; // 'small', 'default', 'large'
    $variant = $variant ?? 'default'; // 'default', 'inverted' (for dark backgrounds)
    
    $sizes = [
        'small' => ['text' => '1.2rem', 'icon' => '35px', 'gap' => '10px'],
        'default' => ['text' => '1.6rem', 'icon' => '45px', 'gap' => '12px'],
        'large' => ['text' => '2.2rem', 'icon' => '60px', 'gap' => '15px'],
    ];
    
    $currentSize = $sizes[$size];
    
    // If variant is inverted (dark background), add light background to ensure logo visibility
    $needsBackground = $variant === 'inverted';
    
    // Text color: always #1e3a5f (dark blue) as per logo design
    $textColor = '#1e3a5f';
@endphp

<div class="merp-logo-container" style="
    display: flex;
    align-items: center;
    gap: {{ $currentSize['gap'] }};
    text-decoration: none;
    {{ $needsBackground ? 'background: rgba(255, 255, 255, 0.95); padding: 8px 16px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);' : '' }}
">
    {{-- Logo Text: MERP in dark blue (#1e3a5f) --}}
    <span class="merp-logo-text" style="
        font-size: {{ $currentSize['text'] }};
        font-weight: 900;
        color: {{ $textColor }};
        letter-spacing: 1px;
        line-height: 1;
        font-family: 'Cairo', sans-serif;
    ">MERP</span>
    
    {{-- Logo Icon: Circle with gradient background and white squares --}}
    <div class="merp-logo-icon" style="
        width: {{ $currentSize['icon'] }};
        height: {{ $currentSize['icon'] }};
        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 168, 156, 0.3);
        flex-shrink: 0;
    ">
        <div style="
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: {{ $size === 'small' ? '3px' : ($size === 'large' ? '6px' : '4px') }};
            padding: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
        ">
            <div style="
                width: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                height: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                background: white;
                border-radius: 3px;
            "></div>
            <div style="
                width: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                height: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                background: white;
                border-radius: 3px;
            "></div>
            <div style="
                width: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                height: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                background: white;
                border-radius: 3px;
            "></div>
            <div style="
                width: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                height: {{ $size === 'small' ? '8px' : ($size === 'large' ? '14px' : '10px') }};
                background: white;
                border-radius: 3px;
            "></div>
        </div>
    </div>
</div>


