<x-admin-layout>
    <x-slot:title>Sustainability Audit</x-slot>

    <style>
        .adm .pg-hdr { margin-bottom: 32px !important; }
        .adm .pg-hdr h1 { font-size: 28px !important; font-weight: 800 !important; color: #111827 !important; margin: 0 0 6px !important; }
        .adm .pg-hdr p { font-size: 15px !important; color: #6b7280 !important; margin: 0 !important; }

        .adm .au-grid { display: grid !important; grid-template-columns: 1.4fr 1fr !important; gap: 28px !important; align-items: start !important; }

        .adm .sec-top { display: flex !important; justify-content: space-between !important; align-items: center !important; margin-bottom: 20px !important; }
        .adm .sec-top h2 { font-size: 20px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 !important; }
        .adm .fl-btn { display: inline-flex !important; align-items: center !important; gap: 6px !important; padding: 8px 16px !important; border: 1px solid #d1d5db !important; border-radius: 10px !important; font-size: 14px !important; font-weight: 500 !important; color: #6b7280 !important; background: #fff !important; cursor: pointer !important; }
        .adm .fl-btn:hover { background: #f9fafb !important; }
        .adm .fl-btn svg { width: 16px !important; height: 16px !important; }

        .adm .au-list { display: flex !important; flex-direction: column !important; gap: 16px !important; }
        .adm .au-item { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; padding: 20px !important; display: flex !important; gap: 20px !important; cursor: pointer !important; transition: all .2s !important; }
        .adm .au-item:hover { border-color: #86efac !important; }
        .adm .au-item.sel { border: 2px solid #15803d !important; box-shadow: 0 4px 16px rgba(21,128,61,.1) !important; }
        .adm .au-th { width: 180px !important; height: 130px !important; border-radius: 12px !important; overflow: hidden !important; flex-shrink: 0 !important; background: #f3f4f6 !important; }
        .adm .au-th img { width: 180px !important; height: 130px !important; object-fit: cover !important; display: block !important; }
        .adm .au-body { flex: 1 !important; display: flex !important; flex-direction: column !important; justify-content: space-between !important; min-width: 0 !important; }
        .adm .au-body-top { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; gap: 12px !important; }
        .adm .au-tit { font-size: 18px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 0 6px !important; }
        .adm .au-loc { font-size: 14px !important; color: #6b7280 !important; display: flex !important; align-items: center !important; gap: 5px !important; }
        .adm .au-loc svg { width: 16px !important; height: 16px !important; color: #9ca3af !important; flex-shrink: 0 !important; }
        .adm .pr-tag { padding: 5px 12px !important; border-radius: 8px !important; font-size: 12px !important; font-weight: 700 !important; white-space: nowrap !important; }
        .adm .pr-tag.hi { background: #fff1f2 !important; color: #e11d48 !important; border: 1px solid #fecdd3 !important; }
        .adm .pr-tag.nr { background: #f3f4f6 !important; color: #6b7280 !important; border: 1px solid #e5e7eb !important; }
        .adm .au-meta { display: flex !important; gap: 16px !important; margin-top: 12px !important; }
        .adm .au-mi { display: flex !important; align-items: center !important; gap: 6px !important; font-size: 13px !important; font-weight: 600 !important; padding: 5px 12px !important; border-radius: 8px !important; }
        .adm .au-mi svg { width: 15px !important; height: 15px !important; }
        .adm .au-mi.dok { background: #dcfce7 !important; color: #15803d !important; }
        .adm .au-mi.dop { background: #f3f4f6 !important; color: #6b7280 !important; }
        .adm .au-mi.tim { background: transparent !important; color: #9ca3af !important; font-weight: 500 !important; padding-left: 0 !important; }

        .adm .au-pan { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; padding: 28px !important; }
        .adm .pan-ey { font-size: 12px !important; font-weight: 700 !important; color: #15803d !important; text-transform: uppercase !important; letter-spacing: .08em !important; margin-bottom: 8px !important; }
        .adm .pan-tit { font-size: 24px !important; font-weight: 800 !important; color: #111827 !important; margin: 0 0 12px !important; }
        .adm .pan-tags { display: flex !important; gap: 8px !important; margin-bottom: 28px !important; padding-bottom: 24px !important; border-bottom: 1px solid #f3f4f6 !important; }
        .adm .ptg { padding: 6px 14px !important; border-radius: 999px !important; font-size: 13px !important; font-weight: 600 !important; }
        .adm .ptg.grn { background: #dcfce7 !important; color: #15803d !important; border: 1px solid #bbf7d0 !important; }
        .adm .ptg.gry { background: #f3f4f6 !important; color: #6b7280 !important; border: 1px solid #e5e7eb !important; }

        .adm .sec-tit { font-size: 17px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 0 16px !important; }
        .adm .doc-list { display: flex !important; flex-direction: column !important; gap: 10px !important; margin-bottom: 28px !important; }
        .adm .doc-item { border: 1px solid #e5e7eb !important; border-radius: 12px !important; padding: 14px 16px !important; display: flex !important; align-items: center !important; gap: 14px !important; cursor: pointer !important; transition: all .15s !important; }
        .adm .doc-item:hover { border-color: #86efac !important; background: #f0fdf4 !important; }
        .adm .dic { width: 44px !important; height: 44px !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0 !important; }
        .adm .dic svg { width: 22px !important; height: 22px !important; }
        .adm .dic.grn { background: #dcfce7 !important; color: #15803d !important; border: 1px solid #bbf7d0 !important; }
        .adm .dic.rs { background: #fff1f2 !important; color: #e11d48 !important; border: 1px solid #fecdd3 !important; }
        .adm .dinfo { flex: 1 !important; }
        .adm .dinfo h4 { font-size: 14px !important; font-weight: 700 !important; color: #111827 !important; margin: 0 0 2px !important; }
        .adm .dinfo p { font-size: 13px !important; color: #9ca3af !important; margin: 0 !important; }
        .adm .dv { width: 36px !important; height: 36px !important; border: none !important; background: transparent !important; border-radius: 8px !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; color: #9ca3af !important; }
        .adm .dv:hover { background: #f3f4f6 !important; color: #15803d !important; }
        .adm .dv svg { width: 18px !important; height: 18px !important; }

        .adm .bg-grid { display: flex !important; flex-wrap: wrap !important; gap: 8px !important; margin-bottom: 28px !important; }
        .adm .ebdg { display: inline-flex !important; align-items: center !important; gap: 7px !important; padding: 8px 16px !important; border-radius: 999px !important; font-size: 14px !important; font-weight: 600 !important; cursor: pointer !important; border: none !important; }
        .adm .ebdg svg { width: 16px !important; height: 16px !important; }
        .adm .ebdg.sel { background: #15803d !important; color: #fff !important; }
        .adm .ebdg.uns { background: #fff !important; color: #374151 !important; border: 1px solid #d1d5db !important; }
        .adm .ebdg.uns:hover { background: #f9fafb !important; }

        .adm .pan-acts { display: flex !important; justify-content: space-between !important; gap: 12px !important; padding-top: 24px !important; border-top: 1px solid #e5e7eb !important; }
        .adm .btn-s { padding: 11px 22px !important; border: 1px solid #d1d5db !important; border-radius: 10px !important; font-size: 14px !important; font-weight: 600 !important; color: #374151 !important; background: #fff !important; cursor: pointer !important; }
        .adm .btn-s:hover { background: #f9fafb !important; }
        .adm .btn-g { display: inline-flex !important; align-items: center !important; gap: 8px !important; padding: 11px 22px !important; border-radius: 10px !important; font-size: 14px !important; font-weight: 600 !important; border: none !important; background: linear-gradient(135deg, #15803d, #166534) !important; color: #fff !important; cursor: pointer !important; }
        .adm .btn-g:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,101,52,.3); }
        .adm .btn-g svg { width: 18px !important; height: 18px !important; }

        /* Dark mode */
        .dark .adm .pg-hdr h1, .dark .adm .sec-top h2, .dark .adm .au-tit, .dark .adm .pan-tit, .dark .adm .sec-tit, .dark .adm .dinfo h4 { color: #f1f5f9 !important; }
        .dark .adm .pg-hdr p, .dark .adm .au-loc, .dark .adm .dinfo p { color: #94a3b8 !important; }
        .dark .adm .au-item { background: #1e293b !important; border-color: #334155 !important; }
        .dark .adm .au-item:hover { border-color: #22c55e !important; }
        .dark .adm .au-item.sel { border-color: #15803d !important; box-shadow: 0 4px 16px rgba(21,128,61,.2) !important; }
        .dark .adm .au-th { background: #334155 !important; }
        .dark .adm .fl-btn { background: #1e293b !important; border-color: #475569 !important; color: #94a3b8 !important; }
        .dark .adm .fl-btn:hover { background: #334155 !important; }
        .dark .adm .pr-tag.hi { background: rgba(225,29,72,.12) !important; color: #fb7185 !important; border-color: rgba(225,29,72,.25) !important; }
        .dark .adm .pr-tag.nr { background: #334155 !important; color: #94a3b8 !important; border-color: #475569 !important; }
        .dark .adm .au-mi.dok { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; }
        .dark .adm .au-mi.dop { background: #334155 !important; color: #94a3b8 !important; }
        .dark .adm .au-pan { background: #1e293b !important; border-color: #334155 !important; }
        .dark .adm .pan-tags { border-bottom-color: #334155 !important; }
        .dark .adm .ptg.grn { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; border-color: rgba(34,197,94,.3) !important; }
        .dark .adm .ptg.gry { background: #334155 !important; color: #94a3b8 !important; border-color: #475569 !important; }
        .dark .adm .doc-item { border-color: #334155 !important; }
        .dark .adm .doc-item:hover { border-color: #22c55e !important; background: rgba(34,197,94,.05) !important; }
        .dark .adm .dic.grn { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; border-color: rgba(34,197,94,.3) !important; }
        .dark .adm .dic.rs { background: rgba(225,29,72,.12) !important; color: #fb7185 !important; border-color: rgba(225,29,72,.25) !important; }
        .dark .adm .dv { color: #64748b !important; }
        .dark .adm .dv:hover { background: #334155 !important; color: #4ade80 !important; }
        .dark .adm .ebdg.uns { background: #0f172a !important; color: #cbd5e1 !important; border-color: #475569 !important; }
        .dark .adm .ebdg.uns:hover { background: #334155 !important; }
        .dark .adm .pan-acts { border-top-color: #334155 !important; }
        .dark .adm .btn-s { background: #0f172a !important; border-color: #475569 !important; color: #cbd5e1 !important; }
        .dark .adm .btn-s:hover { background: #334155 !important; }
    </style>

    <div class="pg-hdr"><h1>Sustainability Audit</h1><p>Review and certify properties against the Bekasi Green Eco-Standards.</p></div>

    <div class="au-grid">
        <div>
            <div class="sec-top"><h2>Pending Audits</h2><button class="fl-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg> Filter</button></div>
            <div class="au-list">
                <div class="au-item sel">
                    <div class="au-th"><img src="{{ asset('images/hero.png') }}" alt=""></div>
                    <div class="au-body">
                        <div><div class="au-body-top"><div><h3 class="au-tit">The Verdant Tower</h3><span class="au-loc"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Jakarta Selatan</span></div><span class="pr-tag hi">High Priority</span></div></div>
                        <div class="au-meta"><span class="au-mi dok"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> 3/3 Docs</span><span class="au-mi tim"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Submitted 2h ago</span></div>
                    </div>
                </div>
                <div class="au-item">
                    <div class="au-th"><img src="{{ asset('images/interior.png') }}" alt=""></div>
                    <div class="au-body">
                        <div><div class="au-body-top"><div><h3 class="au-tit">Oasis Villas</h3><span class="au-loc"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Bekasi Utara</span></div><span class="pr-tag nr">Normal</span></div></div>
                        <div class="au-meta"><span class="au-mi dop"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> 2/3 Docs</span><span class="au-mi tim"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Submitted 1d ago</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="au-pan">
            <div class="pan-ey">Active Audit</div>
            <h2 class="pan-tit">The Verdant Tower</h2>
            <div class="pan-tags"><span class="ptg grn">Commercial</span><span class="ptg gry">New Construction</span></div>
            <h3 class="sec-tit">Submitted Evidence</h3>
            <div class="doc-list">
                <div class="doc-item"><div class="dic grn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div><div class="dinfo"><h4>Energy Modeling Report</h4><p>PDF • 4.2 MB</p></div><button class="dv"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></div>
                <div class="doc-item"><div class="dic rs"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg></div><div class="dinfo"><h4>Water Usage Plan</h4><p>PDF • 1.8 MB</p></div><button class="dv"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></div>
            </div>
            <h3 class="sec-tit">Assign Eco-Badges</h3>
            <div class="bg-grid">
                <button class="ebdg sel"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Net Zero Energy</button>
                <button class="ebdg uns"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg> Zero Waste</button>
                <button class="ebdg uns"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg> Biophilic Design</button>
            </div>
            <div class="pan-acts"><button class="btn-s">Request Revisions</button><button class="btn-g"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Grant Certification</button></div>
        </div>
    </div>
</x-admin-layout>
