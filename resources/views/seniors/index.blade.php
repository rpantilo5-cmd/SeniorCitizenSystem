<x-app-layout>
    <div class="portal-shell">
        <div class="portal-content space-y-6">

            <!-- Page Header -->
            <div class="portal-page-header">
                <div>
                    <p class="portal-eyebrow">Community records</p><h1 class="portal-page-title">Senior citizens directory</h1>
                    <p class="portal-page-description">Registered senior citizens in Barangay Anomar</p>
                </div>
            </div>

            <!-- SUCCESS MESSAGE ALERT -->
            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-xs font-bold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-800 font-bold text-base leading-none">&times;</button>
                </div>
            @endif

            <!-- ERROR / DUPLICATE WARNING ALERT -->
            @if($errors->any())
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-xl text-xs font-bold flex items-center justify-between">
                    <div>
                        <p class="font-extrabold uppercase">Registration Failed / Warning:</p>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-800 font-bold text-base leading-none">&times;</button>
                </div>
            @endif

            <!-- SENIORS TABLE LIST -->
            <div class="portal-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="portal-table">
                        <thead class="text-[11px] font-bold text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">OSCA ID</th>
                                <th class="px-6 py-4">Full Name</th>
                                <th class="px-6 py-4">Birthdate</th>
                                <th class="px-6 py-4">Contact Number</th>
                                <th class="px-6 py-4">Barangay</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($seniors as $senior)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 font-bold text-blue-600">{{ $senior->osca_id }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $senior->last_name }}, {{ $senior->first_name }}</td>
                                    <td class="px-6 py-4 text-slate-600 font-medium">{{ $senior->formatted_birthdate }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $senior->contact_number ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 rounded-lg">
                                            {{ $senior->barangay ?? 'Barangay Anomar' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-xs">
                                        No senior citizens registered yet. Seniors are registered through resident account requests.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>



    </div>
</x-app-layout>
