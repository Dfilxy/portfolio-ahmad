@extends('layouts.admin')

@section('title', 'Manage Messages')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Contact Form Inquiries</h2>
            <p class="text-xs text-zinc-400">View and respond to client and recruiter messages sent through the portfolio</p>
        </div>
    </div>

    <div class="glass-panel rounded-3xl overflow-hidden border-zinc-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-950 text-zinc-400 font-mono uppercase border-b border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Sender</th>
                        <th class="px-6 py-4">Subject</th>
                        <th class="px-6 py-4">Message Body</th>
                        <th class="px-6 py-4">Received</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach($messages as $msg)
                        <tr class="hover:bg-zinc-900/50 {{ !$msg->is_read ? 'bg-purple-950/20' : '' }}">
                            <td class="px-6 py-4">
                                <div class="font-bold text-white">{{ $msg->name }}</div>
                                <a href="mailto:{{ $msg->email }}" class="text-purple-400 font-mono text-[10px] hover:underline">{{ $msg->email }}</a>
                            </td>
                            <td class="px-6 py-4 font-semibold text-zinc-200">
                                {{ $msg->subject ?? 'General Inquiry' }}
                            </td>
                            <td class="px-6 py-4 text-zinc-300 max-w-xs">
                                <p class="line-clamp-2">{{ $msg->message }}</p>
                            </td>
                            <td class="px-6 py-4 font-mono text-zinc-500 text-[10px] whitespace-nowrap">
                                {{ $msg->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if(!$msg->is_read)
                                    <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-400 font-semibold">Mark Read</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-800">
            {{ $messages->links() }}
        </div>
    </div>

</div>
@endsection
