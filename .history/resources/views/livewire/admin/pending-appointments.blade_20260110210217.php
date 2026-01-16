<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-gradient-to-r from-slate-100 to-slate-200">
                <th>Client</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Services</th>
                <th>Date</th>
                <th>Time</th>
                <th>Booked</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($appointments as $app)
            <tr class="hover:bg-slate-50">
                <td>{{ $app->client_name ?? $app->user_name }}</td>
                <td>{{ Str::limit($app->email ?? $app->user_email, 20) }}</td>
                <td>{{ Str::limit($app->phone_number ?? $app->user_phone, 14) }}</td>
                <td>
                    @php $services = json_decode($app->services, true) ?? []; @endphp
                    @forelse($services as $service)
                        <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-1">{{ Str::limit($service, 12) }}</span>
                    @empty
                        <span class="text-xs text-slate-400">No services</span>
                    @endforelse
                </td>
                <td>{{ \Carbon\Carbon::parse($app->date)->format('M d') }}</td>
                <td>{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</td>
                <td>#{{ $loop->iteration }}</td>
                <td>⏳ Pending</td>
                <td class="flex gap-2">
                    <button wire:click="approve({{ $app->id }})" class="bg-green-500 text-white px-2 py-1 rounded">✅ Approve</button>
                    <button wire:click="openDecline({{ $app->id }})" class="bg-red-500 text-white px-2 py-1 rounded">❌ Decline</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center py-10">No pending appointments.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Decline Modal -->
    @if($declineId)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white p-6 rounded-xl w-96">
            <h3 class="font-bold text-lg mb-4">Decline Appointment</h3>
            <textarea wire:model="admin_comment" placeholder="Reason..." class="w-full p-3 border rounded"></textarea>
            @error('admin_comment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            <div class="mt-4 flex justify-end gap-2">
                <button wire:click="$set('declineId', null)" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
                <button wire:click="decline" class="px-4 py-2 bg-red-500 text-white rounded">Decline</button>
            </div>
        </div>
    </div>
    @endif
</div>
