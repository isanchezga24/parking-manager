@extends('parking.layout')

@section('content')
<h1 class="text-xl font-semibold mb-6">Aparkaleku Kudeatzailea</h1>

<form action="{{ route('parking.store') }}" method="POST" class="space-y-6 mb-12 bg-[#FDFDFC] p-6 rounded-xl border border-[#e3e3e0]">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1">
            <label class="text-xs font-bold text-gray-500 uppercase px-1">Matrikula</label>
            <input type="text" name="plate" placeholder="Matrikula" required class="border border-[#e3e3e0] rounded-lg px-4 py-2 outline-none focus:border-[#f53003]">
        </div>
        <div class="flex flex-col gap-1">
            <label class="text-xs font-bold text-gray-500 uppercase px-1">Modeloa</label>
            <input type="text" name="model" placeholder="Modeloa" required class="border border-[#e3e3e0] rounded-lg px-4 py-2 outline-none focus:border-[#f53003]">
        </div>
    </div>
    
    <div class="flex flex-col gap-2">
        <label class="text-xs font-bold text-gray-500 uppercase px-1">Erabiltzaile Hautatua</label>
        <select name="user_id" class="border border-[#e3e3e0] rounded-lg px-4 py-2 bg-white outline-none focus:border-[#f53003]">
            <option value="">-- Berria sortu (Edo idatzi emaila azpian) --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->izena }} {{ $user->abizena }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2">
        <input type="text" name="izena" placeholder="Izena" class="border border-[#e3e3e0] rounded-lg px-3 py-2 text-sm">
        <input type="text" name="abizena" placeholder="Abizena" class="border border-[#e3e3e0] rounded-lg px-3 py-2 text-sm">
        <input type="email" name="email" placeholder="Emaila" class="border border-[#e3e3e0] rounded-lg px-3 py-2 text-sm">
    </div>

    <button type="submit" class="w-full bg-[#1b1b18] text-white py-3 rounded-lg font-medium hover:bg-black transition shadow-md">Gorde Autoa</button>
</form>

<h2 class="text-lg font-semibold mb-4 border-b border-[#e3e3e0] pb-2 text-[#706f6c]">Autoen Zerrenda</h2>
<table class="w-full text-left text-sm">
    <thead class="text-[#706f6c] border-b border-[#e3e3e0]">
        <tr>
            <th class="py-3 px-2">Matrikula</th>
            <th class="py-3 px-2">Modeloa</th>
            <th class="py-3 px-2">Jabea</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-[#eeeeec]">
        @foreach($cars as $car)
        <tr class="hover:bg-[#fdfdfc]">
            <td class="py-4 px-2 font-bold text-[#f53003] uppercase tracking-wider">{{ $car->plate }}</td>
            <td class="py-4 px-2 text-gray-600">{{ $car->model }}</td>
            <td class="py-4 px-2 italic text-gray-500">
                {{ $car->user->izena ?? '---' }} {{ $car->user->abizena ?? '' }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection