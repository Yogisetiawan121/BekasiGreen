<x-admin-layout>
    <x-slot:title>Properties Management</x-slot>

    <style>
        .adm .pg-top { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-bottom: 32px !important; }
        .adm .pg-top h1 { font-size: 28px !important; font-weight: 800 !important; color: #111827 !important; margin: 0 0 6px !important; }
        .adm .pg-top p { font-size: 15px !important; color: #6b7280 !important; margin: 0 !important; }
        .adm .pg-top-acts { display: flex !important; gap: 12px !important; }
        .adm .btn-o { display: inline-flex !important; align-items: center !important; gap: 8px !important; padding: 10px 20px !important; border-radius: 10px !important; font-size: 14px !important; font-weight: 600 !important; cursor: pointer !important; background: #fff !important; color: #374151 !important; border: 1px solid #d1d5db !important; transition: all .15s !important; }
        .adm .btn-o:hover { background: #f9fafb !important; }
        .adm .btn-o svg { width: 18px !important; height: 18px !important; color: #6b7280 !important; }

        .adm .ms-grid { display: grid !important; grid-template-columns: repeat(4, 1fr) !important; gap: 20px !important; margin-bottom: 32px !important; }
        .adm .ms-card { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 14px !important; padding: 24px !important; }
        .adm .ms-top { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-bottom: 16px !important; }
        .adm .ms-ic { width: 44px !important; height: 44px !important; border-radius: 50% !important; display: flex !important; align-items: center !important; justify-content: center !important; }
        .adm .ms-ic svg { width: 22px !important; height: 22px !important; }
        .adm .ms-ic.grn { background: #dcfce7 !important; color: #15803d !important; }
        .adm .ms-ic.em { background: #d1fae5 !important; color: #059669 !important; }
        .adm .ms-ic.rs { background: #ffe4e6 !important; color: #e11d48 !important; }
        .adm .ms-ic.sl { background: #f1f5f9 !important; color: #475569 !important; }
        .adm .ms-tag { padding: 4px 10px !important; border-radius: 6px !important; font-size: 12px !important; font-weight: 600 !important; background: #f3f4f6 !important; color: #6b7280 !important; }
        .adm .ms-val { font-size: 32px !important; font-weight: 800 !important; color: #111827 !important; margin-bottom: 4px !important; }
        .adm .ms-lbl { font-size: 14px !important; color: #6b7280 !important; }

        .adm .tbl-card { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; overflow: hidden !important; }
        .adm .tbl-bar { padding: 20px 28px !important; border-bottom: 1px solid #e5e7eb !important; display: flex !important; justify-content: space-between !important; align-items: center !important; flex-wrap: wrap !important; gap: 12px !important; }
        .adm .tbl-tabs { display: flex !important; gap: 8px !important; }
        .adm .tbl-tab { padding: 8px 18px !important; border-radius: 999px !important; font-size: 14px !important; font-weight: 500 !important; border: 1px solid #e5e7eb !important; background: #fff !important; color: #6b7280 !important; cursor: pointer !important; }
        .adm .tbl-tab:hover { background: #f9fafb !important; }
        .adm .tbl-tab.act { background: #dcfce7 !important; color: #15803d !important; border-color: #bbf7d0 !important; font-weight: 600 !important; }
        .adm .tbl-src { position: relative !important; }
        .adm .tbl-src svg { position: absolute !important; left: 14px !important; top: 50% !important; transform: translateY(-50%) !important; width: 16px !important; height: 16px !important; color: #9ca3af !important; }
        .adm .tbl-src input { padding: 8px 16px 8px 40px !important; border: 1px solid #e5e7eb !important; border-radius: 10px !important; font-size: 14px !important; background: #f9fafb !important; width: 260px !important; outline: none !important; }
        .adm .tbl-src input:focus { border-color: #15803d !important; background: #fff !important; }

        .adm .ptbl { width: 100% !important; border-collapse: collapse !important; }
        .adm .ptbl th { padding: 14px 28px !important; font-size: 12px !important; font-weight: 600 !important; color: #9ca3af !important; text-transform: uppercase !important; letter-spacing: .05em !important; text-align: left !important; border-bottom: 1px solid #e5e7eb !important; }
        .adm .ptbl th:last-child { text-align: right !important; }
        .adm .ptbl td { padding: 18px 28px !important; vertical-align: middle !important; }
        .adm .ptbl tbody tr { border-bottom: 1px solid #f3f4f6 !important; transition: background .1s !important; }
        .adm .ptbl tbody tr:hover { background: #f9fafb !important; }
        .adm .ptbl tbody tr:last-child { border-bottom: none !important; }

        .adm .pc { display: flex !important; align-items: center !important; gap: 16px !important; }
        .adm .pc-th { width: 56px !important; height: 56px !important; border-radius: 12px !important; overflow: hidden !important; flex-shrink: 0 !important; background: #f3f4f6 !important; }
        .adm .pc-th img { width: 56px !important; height: 56px !important; object-fit: cover !important; display: block !important; }
        .adm .pc-ph { width: 56px !important; height: 56px !important; border-radius: 12px !important; background: #f3f4f6 !important; display: flex !important; align-items: center !important; justify-content: center !important; color: #9ca3af !important; border: 1px solid #e5e7eb !important; flex-shrink: 0 !important; }
        .adm .pc-ph svg { width: 24px !important; height: 24px !important; }
        .adm .pc-nm { font-size: 15px !important; font-weight: 700 !important; color: #111827 !important; margin-bottom: 2px !important; }
        .adm .pc-id { font-size: 13px !important; color: #9ca3af !important; }
        .adm .pc-loc { font-size: 14px !important; color: #374151 !important; }
        .adm .pc-pr { font-size: 15px !important; font-weight: 700 !important; color: #111827 !important; }

        .adm .cb { display: inline-flex !important; align-items: center !important; gap: 6px !important; padding: 6px 14px !important; border-radius: 999px !important; font-size: 13px !important; font-weight: 600 !important; }
        .adm .cb svg { width: 14px !important; height: 14px !important; }
        .adm .cb.pl { background: #dcfce7 !important; color: #15803d !important; border: 1px solid #bbf7d0 !important; }
        .adm .cb.gd { background: #f3f4f6 !important; color: #374151 !important; border: 1px solid #e5e7eb !important; }
        .adm .cb.pd { background: #fff1f2 !important; color: #e11d48 !important; border: 1px solid #fecdd3 !important; }

        .adm .ab { display: flex !important; justify-content: flex-end !important; gap: 4px !important; }
        .adm .abtn { width: 36px !important; height: 36px !important; border: none !important; background: transparent !important; border-radius: 8px !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; color: #9ca3af !important; transition: all .15s !important; }
        .adm .abtn:hover { background: #f3f4f6 !important; }
        .adm .abtn svg { width: 18px !important; height: 18px !important; }

        .adm .tbl-ft { padding: 18px 28px !important; border-top: 1px solid #e5e7eb !important; display: flex !important; justify-content: space-between !important; align-items: center !important; }
        .adm .tbl-ft-info { font-size: 14px !important; color: #6b7280 !important; }
        .adm .pgn { display: flex !important; gap: 4px !important; }
        .adm .pgb { min-width: 36px !important; height: 36px !important; border: 1px solid #e5e7eb !important; background: #fff !important; border-radius: 8px !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 14px !important; font-weight: 500 !important; color: #374151 !important; cursor: pointer !important; }
        .adm .pgb:hover { background: #f9fafb !important; }
        .adm .pgb.act { background: #15803d !important; color: #fff !important; border-color: #15803d !important; }

        /* Dark mode */
        .dark .adm .pg-top h1, .dark .adm .ms-val, .dark .adm .pc-nm, .dark .adm .pc-pr { color: #f1f5f9 !important; }
        .dark .adm .pg-top p, .dark .adm .ms-lbl, .dark .adm .tbl-ft-info, .dark .adm .pc-id { color: #94a3b8 !important; }
        .dark .adm .pc-loc { color: #cbd5e1 !important; }
        .dark .adm .btn-o { background: #1e293b !important; color: #cbd5e1 !important; border-color: #475569 !important; }
        .dark .adm .btn-o:hover { background: #334155 !important; }
        .dark .adm .btn-o svg { color: #94a3b8 !important; }
        .dark .adm .ms-card, .dark .adm .tbl-card { background: #1e293b !important; border-color: #334155 !important; }
        .dark .adm .ms-tag { background: #334155 !important; color: #94a3b8 !important; }
        .dark .adm .ms-ic.grn { background: rgba(34,197,94,.15) !important; }
        .dark .adm .ms-ic.em { background: rgba(5,150,105,.15) !important; }
        .dark .adm .ms-ic.rs { background: rgba(225,29,72,.15) !important; }
        .dark .adm .ms-ic.sl { background: rgba(71,85,105,.3) !important; }
        .dark .adm .tbl-bar { border-bottom-color: #334155 !important; }
        .dark .adm .tbl-tab { background: #0f172a !important; border-color: #475569 !important; color: #94a3b8 !important; }
        .dark .adm .tbl-tab:hover { background: #334155 !important; }
        .dark .adm .tbl-tab.act { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; border-color: rgba(34,197,94,.3) !important; }
        .dark .adm .tbl-src input { background: #0f172a !important; border-color: #475569 !important; color: #e2e8f0 !important; }
        .dark .adm .ptbl th { color: #64748b !important; border-bottom-color: #334155 !important; }
        .dark .adm .ptbl tbody tr { border-bottom-color: #1e293b !important; }
        .dark .adm .ptbl tbody tr:hover { background: #334155 !important; }
        .dark .adm .pc-ph { background: #334155 !important; border-color: #475569 !important; color: #64748b !important; }
        .dark .adm .cb.pl { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; border-color: rgba(34,197,94,.3) !important; }
        .dark .adm .cb.gd { background: #334155 !important; color: #cbd5e1 !important; border-color: #475569 !important; }
        .dark .adm .cb.pd { background: rgba(225,29,72,.12) !important; color: #fb7185 !important; border-color: rgba(225,29,72,.25) !important; }
        .dark .adm .abtn { color: #64748b !important; }
        .dark .adm .abtn:hover { background: #334155 !important; color: #e2e8f0 !important; }
        .dark .adm .tbl-ft { border-top-color: #334155 !important; }
        .dark .adm .pgb { background: #0f172a !important; border-color: #475569 !important; color: #cbd5e1 !important; }
        .dark .adm .pgb:hover { background: #334155 !important; }
    </style>

    <div class="pg-top">
        <div><h1>Properties Management</h1><p>Manage and monitor all eco-certified real estate listings.</p></div>
        <div class="pg-top-acts">
            <button class="btn-o"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg> Filters</button>
            <button class="btn-o"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export</button>
        </div>
    </div>

    <div class="ms-grid">
        <div class="ms-card"><div class="ms-top"><div class="ms-ic grn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div><span class="ms-tag">Total</span></div><div class="ms-val">248</div><div class="ms-lbl">Active Listings</div></div>
        <div class="ms-card"><div class="ms-top"><div class="ms-ic em"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><span class="ms-tag">Certified</span></div><div class="ms-val">186</div><div class="ms-lbl">LEED / Green Mark</div></div>
        <div class="ms-card"><div class="ms-top"><div class="ms-ic rs"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><span class="ms-tag">Pending</span></div><div class="ms-val">32</div><div class="ms-lbl">Awaiting Review</div></div>
        <div class="ms-card"><div class="ms-top"><div class="ms-ic sl"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></div><span class="ms-tag">Views</span></div><div class="ms-val">12.4k</div><div class="ms-lbl">Last 30 Days</div></div>
    </div>

    <div class="tbl-card">
        <div class="tbl-bar">
            <div class="tbl-tabs"><button class="tbl-tab act">All Properties</button><button class="tbl-tab">LEED Platinum</button><button class="tbl-tab">Green Mark</button><button class="tbl-tab">Pending</button></div>
            <div class="tbl-src"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg><input type="text" placeholder="Search table..."></div>
        </div>
        <table class="ptbl">
            <thead><tr><th>Property</th><th>Location</th><th>Price</th><th>Certification</th><th>Actions</th></tr></thead>
            <tbody>
                <tr>
                    <td><div class="pc"><div class="pc-th"><img src="{{ asset('images/hero.png') }}" alt=""></div><div><div class="pc-nm">Oasis Residence #4A</div><div class="pc-id">ID: BKG-2024-101</div></div></div></td>
                    <td class="pc-loc">Bekasi Barat</td>
                    <td class="pc-pr">Rp 4.5B</td>
                    <td><span class="cb pl"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> LEED Platinum</span></td>
                    <td><div class="ab"><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></td>
                </tr>
                <tr>
                    <td><div class="pc"><div class="pc-th"><img src="{{ asset('images/interior.png') }}" alt=""></div><div><div class="pc-nm">Verdant Townhouse Block C</div><div class="pc-id">ID: BKG-2024-089</div></div></div></td>
                    <td class="pc-loc">Bekasi Selatan</td>
                    <td class="pc-pr">Rp 2.8B</td>
                    <td><span class="cb gd"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Green Mark Gold</span></td>
                    <td><div class="ab"><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></td>
                </tr>
                <tr>
                    <td><div class="pc"><div class="pc-ph"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div><div><div class="pc-nm">Eco-Loft Project Beta</div><div class="pc-id">ID: BKG-2024-112</div></div></div></td>
                    <td class="pc-loc">Cikarang Barat</td>
                    <td class="pc-pr">Rp 1.2B</td>
                    <td><span class="cb pd"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Pending Review</span></td>
                    <td><div class="ab"><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="abtn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></td>
                </tr>
            </tbody>
        </table>
        <div class="tbl-ft"><span class="tbl-ft-info">Showing 1 to 3 of 248 entries</span><div class="pgn"><button class="pgb">&lt;</button><button class="pgb act">1</button><button class="pgb">2</button><button class="pgb">3</button><button class="pgb">&gt;</button></div></div>
    </div>
</x-admin-layout>
