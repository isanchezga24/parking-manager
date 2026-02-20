@extends('parking.layout')

@section('content')
<h1 class="text-xl font-semibold mb-6 text-[#1b1b18]">Bilaketa Aurreratua</h1>

<form action="{{ route('parking.search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10 items-end">
    <div class="flex flex-col gap-1">
        <label class="text-xs font-bold text-gray-500 uppercase px-1">Data:</label>
        <input type="date" name="date" value="{{ request('date') }}" class="border border-[#e3e3e0] rounded-lg px-4 py-2 outline-none focus:border-[#f53003]">
    </div>
    <div class="flex flex-col gap-1">
        <label class="text-xs font-bold text-gray-500 uppercase px-1">Jabea:</label>
        <select name="search_user_id" class="border border-[#e3e3e0] rounded-lg px-4 py-2 bg-white outline-none focus:border-[#f53003]">
            <option value="">-- Denak --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('search_user_id') == $user->id ? 'selected' : '' }}>{{ $user->izena }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="bg-[#1b1b18] text-white px-6 py-2 rounded-lg font-medium hover:bg-black transition">Bilatu</button>
</form>

<div class="space-y-3">
    @forelse($results as $car)
        <div class="p-4 border border-[#eeeeec] rounded-lg flex justify-between items-center bg-white hover:border-[#f53003] transition-colors">
            <div>
                <span class="font-bold text-[#1b1b18] mr-2 uppercase tracking-wide">{{ $car->plate }}</span>
                <span class="text-sm text-gray-500 italic">{{ $car->user->izena ?? '' }}</span>
            </div>
            <span class="text-xs text-gray-400 font-mono">{{ $car->created_at->format('Y-m-d') }}</span>
        </div>
    @empty
        <p class="text-center py-10 text-gray-400 border border-dashed border-[#e3e3e0] rounded-lg italic">Ez da emaitzarik aurkitu.</p>
    @endforelse
</div>
@endsection