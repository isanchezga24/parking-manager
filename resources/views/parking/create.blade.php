@extends('parking.layout')

@section('content')
<h1 class="text-xl font-semibold mb-6">Auto Berria Erregistratu</h1>
<p class="text-gray-500 mb-6 italic">Erabili orri nagusiko formularioa autoak eta jabeak kudeatzeko.</p>
<a href="{{ route('parking.index') }}" class="inline-block bg-[#1b1b18] text-white px-6 py-2 rounded-lg font-medium hover:bg-black transition shadow-md">
    &larr; Zerrendara itzuli
</a>
@endsection