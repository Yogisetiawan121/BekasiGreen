<x-admin-layout>
    <x-slot:title>Dashboard</x-slot>

    <style>
        .adm .pg-hdr { margin-bottom: 32px !important; }
        .adm .pg-hdr h1 { font-size: 28px !important; font-weight: 800 !important; color: #111827 !important; margin: 0 0 6px !important; }
        .adm .pg-hdr p { font-size: 15px !important; color: #6b7280 !important; margin: 0 !important; }

        .adm .st-grid { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 24px !important; margin-bottom: 32px !important; }
        .adm .st-card { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; padding: 28px !important; position: relative !important; overflow: hidden !important; }
        .adm .st-card-top { display: flex !important; align-items: center !important; gap: 12px !important; margin-bottom: 20px !important; }
        .adm .st-icon { width: 48px !important; height: 48px !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; }
        .adm .st-icon svg { width: 24px !important; height: 24px !important; }
        .adm .st-icon.grn { background: #dcfce7 !important; color: #15803d !important; }
        .adm .st-icon.blu { background: #dbeafe !important; color: #2563eb !important; }
        .adm .st-icon.pur { background: #ede9fe !important; color: #7c3aed !important; }
        .adm .st-label { font-size: 13px !important; font-weight: 600 !important; color: #6b7280 !important; text-transform: uppercase !important; letter-spacing: .06em !important; }
        .adm .st-val { font-size: 40px !important; font-weight: 800 !important; color: #111827 !important; line-height: 1 !important; margin-bottom: 8px !important; }
        .adm .st-trend { font-size: 14px !important; font-weight: 600 !important; display: flex !important; align-items: center !important; gap: 6px !important; }
        .adm .st-trend.up { color: #16a34a !important; }
        .adm .st-trend.neut { color: #6b7280 !important; }
        .adm .st-trend svg { width: 16px !important; height: 16px !important; }

        .adm .bt-grid { display: grid !important; grid-template-columns: 2fr 1fr !important; gap: 24px !important; }
        .adm .crd { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; padding: 28px !important; }
        .adm .crd-hdr { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-bottom: 24px !important; }
        .adm .crd-hdr h2 { font-size: 20px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 0 4px !important; }
        .adm .crd-hdr p { font-size: 14px !important; color: #6b7280 !important; margin: 0 !important; }
        .adm .crd-hdr select { padding: 8px 14px !important; border: 1px solid #e5e7eb !important; border-radius: 10px !important; font-size: 14px !important; color: #374151 !important; background: #fff !important; outline: none !important; }

        .adm .chart { height: 240px !important; display: flex !important; align-items: flex-end !important; gap: 12px !important; padding: 0 8px !important; margin-top: 16px !important; }
        .adm .ch-g { flex: 1 !important; display: flex !important; flex-direction: column !important; align-items: center !important; gap: 10px !important; }
        .adm .ch-bar { width: 100% !important; border-radius: 6px 6px 0 0 !important; min-height: 4px !important; }
        .adm .ch-bar.g1 { background: linear-gradient(to top, #15803d, #22c55e) !important; }
        .adm .ch-bar.g2 { background: linear-gradient(to top, #bbf7d0, #dcfce7) !important; }
        .adm .ch-lbl { font-size: 12px !important; color: #9ca3af !important; font-weight: 500 !important; }

        .adm .sub-list { display: flex !important; flex-direction: column !important; gap: 16px !important; }
        .adm .sub-item { display: flex !important; align-items: center !important; gap: 14px !important; padding: 12px !important; border-radius: 12px !important; transition: background .15s !important; }
        .adm .sub-item:hover { background: #f9fafb !important; }
        .adm .sub-thumb { width: 52px !important; height: 52px !important; border-radius: 10px !important; overflow: hidden !important; flex-shrink: 0 !important; background: #f3f4f6 !important; }
        .adm .sub-thumb img { width: 52px !important; height: 52px !important; object-fit: cover !important; display: block !important; }
        .adm .sub-thumb-ph { width: 52px !important; height: 52px !important; border-radius: 10px !important; background: #f3f4f6 !important; display: flex !important; align-items: center !important; justify-content: center !important; color: #9ca3af !important; flex-shrink: 0 !important; border: 1px solid #e5e7eb !important; }
        .adm .sub-thumb-ph svg { width: 24px !important; height: 24px !important; }
        .adm .sub-info { flex: 1 !important; min-width: 0 !important; }
        .adm .sub-info h4 { font-size: 15px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 0 2px !important; overflow: hidden !important; text-overflow: ellipsis !important; white-space: nowrap !important; }
        .adm .sub-info p { font-size: 13px !important; color: #6b7280 !important; margin: 0 !important; }
        .adm .bdg { padding: 6px 14px !important; border-radius: 8px !important; font-size: 13px !important; font-weight: 600 !important; border: none !important; cursor: pointer !important; white-space: nowrap !important; }
        .adm .bdg-g { background: #dcfce7 !important; color: #15803d !important; }
        .adm .bdg-g:hover { background: #bbf7d0 !important; }
        .adm .bdg-n { background: #f3f4f6 !important; color: #6b7280 !important; }

        .adm .va { font-size: 14px !important; font-weight: 600 !important; color: #15803d !important; text-decoration: none !important; }
        .adm .va:hover { color: #166534 !important; }

        /* Dark mode */
        .dark .adm .pg-hdr h1 { color: #f1f5f9 !important; }
        .dark .adm .pg-hdr p, .dark .adm .st-label, .dark .adm .ch-lbl { color: #94a3b8 !important; }
        .dark .adm .st-card, .dark .adm .crd { background: #1e293b !important; border-color: #334155 !important; }
        .dark .adm .st-val, .dark .adm .crd-hdr h2, .dark .adm .sub-info h4 { color: #f1f5f9 !important; }
        .dark .adm .crd-hdr p, .dark .adm .sub-info p { color: #94a3b8 !important; }
        .dark .adm .crd-hdr select { background: #0f172a !important; border-color: #334155 !important; color: #cbd5e1 !important; }
        .dark .adm .st-trend.neut { color: #94a3b8 !important; }
        .dark .adm .sub-item:hover { background: #334155 !important; }
        .dark .adm .sub-thumb-ph { background: #334155 !important; border-color: #475569 !important; color: #64748b !important; }
        .dark .adm .bdg-g { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; }
        .dark .adm .bdg-n { background: #334155 !important; color: #94a3b8 !important; }
        .dark .adm .ch-bar.g2 { background: linear-gradient(to top, #334155, #475569) !important; }
        .dark .adm .va { color: #4ade80 !important; }
        .dark .adm .st-icon.grn { background: rgba(34,197,94,.15) !important; }
        .dark .adm .st-icon.blu { background: rgba(37,99,235,.15) !important; }
        .dark .adm .st-icon.pur { background: rgba(124,58,237,.15) !important; }
    </style>

    <div class="pg-hdr">
        <h1>Dashboard Overview</h1>
        <p>Track key metrics and sustainability impact for Bekasi Green.</p>
    </div>

    <div class="st-grid">
        <div class="st-card">
            <div class="st-card-top">
                <div class="st-icon grn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
                <span class="st-label">Total Properties</span>
            </div>
            <div class="st-val">1,240</div>
            <div class="st-trend up"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg> +12% this month</div>
        </div>
        <div class="st-card">
            <div class="st-card-top">
                <div class="st-icon blu"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
                <span class="st-label">Active Users</span>
            </div>
            <div class="st-val">8,500</div>
            <div class="st-trend up"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg> +5.4% this month</div>
        </div>
        <div class="st-card">
            <div class="st-card-top">
                <div class="st-icon pur"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                <span class="st-label">Total Revenue</span>
            </div>
            <div class="st-val">Rp 45B</div>
            <div class="st-trend neut"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Year to date</div>
        </div>
    </div>

    <div class="bt-grid">
        <div class="crd">
            <div class="crd-hdr">
                <div><h2>Sustainability Impact</h2><p>Carbon offset and green certifications growth</p></div>
                <select><option>This Year</option><option>Last Year</option></select>
            </div>
            <div class="chart">
                <div class="ch-g"><div class="ch-bar g1" style="height:35%"></div><span class="ch-lbl">Jan</span></div>
                <div class="ch-g"><div class="ch-bar g2" style="height:28%"></div><span class="ch-lbl">Feb</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:50%"></div><span class="ch-lbl">Mar</span></div>
                <div class="ch-g"><div class="ch-bar g2" style="height:42%"></div><span class="ch-lbl">Apr</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:65%"></div><span class="ch-lbl">May</span></div>
                <div class="ch-g"><div class="ch-bar g2" style="height:55%"></div><span class="ch-lbl">Jun</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:72%"></div><span class="ch-lbl">Jul</span></div>
                <div class="ch-g"><div class="ch-bar g2" style="height:60%"></div><span class="ch-lbl">Aug</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:80%"></div><span class="ch-lbl">Sep</span></div>
                <div class="ch-g"><div class="ch-bar g2" style="height:68%"></div><span class="ch-lbl">Oct</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:88%"></div><span class="ch-lbl">Nov</span></div>
                <div class="ch-g"><div class="ch-bar g1" style="height:95%"></div><span class="ch-lbl">Dec</span></div>
            </div>
        </div>
        <div class="crd">
            <div class="crd-hdr"><h2>Recent Submissions</h2><a href="#" class="va">View All →</a></div>
            <div class="sub-list">
                <div class="sub-item">
                    <div class="sub-thumb"><img src="{{ asset('images/hero.png') }}" alt=""></div>
                    <div class="sub-info"><h4>Eco-Villa Residence</h4><p>South Jakarta</p></div>
                    <button class="bdg bdg-g">Review</button>
                </div>
                <div class="sub-item">
                    <div class="sub-thumb"><img src="{{ asset('images/water.png') }}" alt=""></div>
                    <div class="sub-info"><h4>Greenway Apartments</h4><p>Bekasi Barat</p></div>
                    <button class="bdg bdg-g">Review</button>
                </div>
                <div class="sub-item">
                    <div class="sub-thumb-ph"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
                    <div class="sub-info"><h4>Solar Park Complex</h4><p>Pending Materials</p></div>
                    <span class="bdg bdg-n">Incomplete</span>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
