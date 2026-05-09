<x-admin-layout>
    <x-slot:title>User Management</x-slot>

    <style>
        .adm .pg-top { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-bottom: 32px !important; }
        .adm .pg-top h1 { font-size: 28px !important; font-weight: 800 !important; color: #111827 !important; margin: 0 0 6px !important; }
        .adm .pg-top p { font-size: 15px !important; color: #6b7280 !important; margin: 0 !important; }
        .adm .btn-p { display: inline-flex !important; align-items: center !important; gap: 8px !important; padding: 11px 22px !important; border-radius: 10px !important; font-size: 14px !important; font-weight: 600 !important; cursor: pointer !important; border: none !important; background: linear-gradient(135deg, #15803d, #166534) !important; color: #fff !important; }
        .adm .btn-p:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,101,52,.3); }
        .adm .btn-p svg { width: 18px !important; height: 18px !important; }

        .adm .tbl-card { background: #fff !important; border: 1px solid #e5e7eb !important; border-radius: 16px !important; overflow: hidden !important; }
        .adm .tbl-ctrl { padding: 20px 28px !important; border-bottom: 1px solid #e5e7eb !important; display: flex !important; justify-content: space-between !important; align-items: center !important; flex-wrap: wrap !important; gap: 12px !important; background: #fafafa !important; }
        .adm .tbl-ctrl-l { display: flex !important; gap: 12px !important; align-items: center !important; flex-wrap: wrap !important; }
        .adm .ctrl-src { position: relative !important; }
        .adm .ctrl-src svg { position: absolute !important; left: 14px !important; top: 50% !important; transform: translateY(-50%) !important; width: 16px !important; height: 16px !important; color: #9ca3af !important; }
        .adm .ctrl-src input { padding: 9px 16px 9px 40px !important; border: 1px solid #d1d5db !important; border-radius: 10px !important; font-size: 14px !important; background: #fff !important; width: 260px !important; outline: none !important; }
        .adm .ctrl-src input:focus { border-color: #15803d !important; }
        .adm .ctrl-sel { padding: 9px 14px !important; border: 1px solid #d1d5db !important; border-radius: 10px !important; font-size: 14px !important; color: #374151 !important; background: #fff !important; outline: none !important; cursor: pointer !important; }

        .adm .utbl { width: 100% !important; border-collapse: collapse !important; }
        .adm .utbl th { padding: 14px 28px !important; font-size: 12px !important; font-weight: 600 !important; color: #9ca3af !important; text-transform: uppercase !important; letter-spacing: .05em !important; text-align: left !important; border-bottom: 1px solid #e5e7eb !important; }
        .adm .utbl td { padding: 18px 28px !important; vertical-align: middle !important; }
        .adm .utbl tbody tr { border-bottom: 1px solid #f3f4f6 !important; }
        .adm .utbl tbody tr:hover { background: #f9fafb !important; }
        .adm .utbl tbody tr:last-child { border-bottom: none !important; }

        .adm .uc { display: flex !important; align-items: center !important; gap: 14px !important; }
        .adm .ua { width: 44px !important; height: 44px !important; border-radius: 10px !important; overflow: hidden !important; flex-shrink: 0 !important; }
        .adm .ua img { width: 44px !important; height: 44px !important; object-fit: cover !important; display: block !important; }
        .adm .ua-txt { width: 44px !important; height: 44px !important; border-radius: 10px !important; background: #e5e7eb !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 14px !important; font-weight: 700 !important; color: #6b7280 !important; flex-shrink: 0 !important; }
        .adm .un { font-size: 15px !important; font-weight: 700 !important; color: #111827 !important; }
        .adm .ue { font-size: 14px !important; color: #6b7280 !important; }

        .adm .rt { padding: 5px 14px !important; border-radius: 999px !important; font-size: 13px !important; font-weight: 600 !important; background: #f3f4f6 !important; color: #6b7280 !important; border: 1px solid #e5e7eb !important; display: inline-block !important; }
        .adm .st { display: inline-flex !important; align-items: center !important; gap: 6px !important; padding: 5px 14px !important; border-radius: 999px !important; font-size: 13px !important; font-weight: 600 !important; }
        .adm .sd { width: 7px !important; height: 7px !important; border-radius: 50% !important; display: inline-block !important; }
        .adm .st.on { background: #dcfce7 !important; color: #15803d !important; }
        .adm .st.on .sd { background: #22c55e !important; }
        .adm .st.off { background: #f3f4f6 !important; color: #6b7280 !important; }
        .adm .st.off .sd { background: #9ca3af !important; }

        .adm .tbl-ft { padding: 18px 28px !important; border-top: 1px solid #e5e7eb !important; display: flex !important; justify-content: space-between !important; align-items: center !important; }
        .adm .tbl-ft-info { font-size: 14px !important; color: #6b7280 !important; }
        .adm .pgn { display: flex !important; gap: 4px !important; }
        .adm .pgb { min-width: 36px !important; height: 36px !important; border: 1px solid #e5e7eb !important; background: #fff !important; border-radius: 8px !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 14px !important; font-weight: 500 !important; color: #374151 !important; cursor: pointer !important; }
        .adm .pgb.act { background: #15803d !important; color: #fff !important; border-color: #15803d !important; }
        .adm .pgb svg { width: 18px !important; height: 18px !important; }
        .adm input[type="checkbox"] { width: 18px !important; height: 18px !important; accent-color: #15803d !important; cursor: pointer !important; }

        /* Dark mode */
        .dark .adm .pg-top h1, .dark .adm .un { color: #f1f5f9 !important; }
        .dark .adm .pg-top p, .dark .adm .ue, .dark .adm .tbl-ft-info { color: #94a3b8 !important; }
        .dark .adm .tbl-card { background: #1e293b !important; border-color: #334155 !important; }
        .dark .adm .tbl-ctrl { background: #1e293b !important; border-bottom-color: #334155 !important; }
        .dark .adm .ctrl-src input { background: #0f172a !important; border-color: #475569 !important; color: #e2e8f0 !important; }
        .dark .adm .ctrl-sel { background: #0f172a !important; border-color: #475569 !important; color: #cbd5e1 !important; }
        .dark .adm .utbl th { color: #64748b !important; border-bottom-color: #334155 !important; }
        .dark .adm .utbl tbody tr { border-bottom-color: #1e293b !important; }
        .dark .adm .utbl tbody tr:hover { background: #334155 !important; }
        .dark .adm .ua-txt { background: #334155 !important; color: #94a3b8 !important; }
        .dark .adm .rt { background: #334155 !important; color: #94a3b8 !important; border-color: #475569 !important; }
        .dark .adm .st.on { background: rgba(34,197,94,.15) !important; color: #4ade80 !important; }
        .dark .adm .st.off { background: #334155 !important; color: #94a3b8 !important; }
        .dark .adm .tbl-ft { border-top-color: #334155 !important; }
        .dark .adm .pgb { background: #0f172a !important; border-color: #475569 !important; color: #cbd5e1 !important; }
        .dark .adm .pgb:hover { background: #334155 !important; }
    </style>

    <div class="pg-top">
        <div><h1>User Management</h1><p>Manage system access, roles, and account statuses.</p></div>
        <button class="btn-p"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg> Add New User</button>
    </div>

    <div class="tbl-card">
        <div class="tbl-ctrl">
            <div class="tbl-ctrl-l">
                <div class="ctrl-src"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg><input type="text" placeholder="Search users..."></div>
                <select class="ctrl-sel"><option>Role: All</option><option>Buyer</option><option>Agent</option><option>Seller</option><option>Admin</option></select>
                <select class="ctrl-sel"><option>Status: Active</option><option>Offline</option><option>Suspended</option></select>
            </div>
            <select class="ctrl-sel"><option>Bulk Actions</option><option>Delete Selected</option><option>Deactivate</option></select>
        </div>

        <table class="utbl">
            <thead><tr><th style="width:40px"><input type="checkbox"></th><th>User</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
            <tbody>
                <tr><td><input type="checkbox"></td><td><div class="uc"><div class="ua"><img src="https://ui-avatars.com/api/?name=Sarah+Jenkins&background=dcfce7&color=15803d&bold=true&size=88" alt=""></div><span class="un">Sarah Jenkins</span></div></td><td class="ue">sarah.j@example.com</td><td><span class="rt">Buyer</span></td><td><span class="st on"><span class="sd"></span> Active</span></td></tr>
                <tr><td><input type="checkbox"></td><td><div class="uc"><div class="ua"><img src="https://ui-avatars.com/api/?name=Marcus+Tran&background=f3f4f6&color=374151&bold=true&size=88" alt=""></div><span class="un">Marcus Tran</span></div></td><td class="ue">mtran.realestate@example.com</td><td><span class="rt">Agent</span></td><td><span class="st on"><span class="sd"></span> Active</span></td></tr>
                <tr><td><input type="checkbox"></td><td><div class="uc"><div class="ua-txt">ED</div><span class="un">Elena Diaz</span></div></td><td class="ue">elena.investments@example.com</td><td><span class="rt">Seller</span></td><td><span class="st off"><span class="sd"></span> Offline</span></td></tr>
                <tr><td><input type="checkbox"></td><td><div class="uc"><div class="ua"><img src="https://ui-avatars.com/api/?name=Andi+Pratama&background=dbeafe&color=2563eb&bold=true&size=88" alt=""></div><span class="un">Andi Pratama</span></div></td><td class="ue">andi.p@bekasigreen.co.id</td><td><span class="rt">Admin</span></td><td><span class="st on"><span class="sd"></span> Active</span></td></tr>
            </tbody>
        </table>

        <div class="tbl-ft"><span class="tbl-ft-info">Showing 1 to 4 of 45 results</span><div class="pgn"><button class="pgb"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button><button class="pgb act">1</button><button class="pgb">2</button><button class="pgb">3</button><button class="pgb"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button></div></div>
    </div>
</x-admin-layout>
