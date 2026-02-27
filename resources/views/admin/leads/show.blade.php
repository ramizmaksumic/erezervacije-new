@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto py-12">

    <h1 class="text-3xl font-bold mb-6">
        {{ $lead->naziv_objekta }}
    </h1>

    @if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid md:grid-cols-2 gap-8">

        <!-- Info -->
        <div class="bg-white p-6 rounded shadow">
            <p><strong>Email:</strong> {{ $lead->email }}</p>
            <p><strong>Telefon:</strong> {{ $lead->telefon }}</p>
            <p><strong>Grad:</strong> {{ $lead->grad }}</p>
            <p class="mt-4 text-gray-600">
                {{ $lead->poruka }}
            </p>
        </div>

        <!-- Update -->
        <div class="bg-white p-6 rounded shadow">

            <form method="POST" action="{{ route('admin.leads.update',$lead->id) }}">
                @csrf

                <label class="block mb-2 font-semibold">Status</label>
                <select name="status" class="w-full border rounded p-2 mb-4">
                    <option value="novi" @selected($lead->status=='novi')>Novi</option>
                    <option value="kontaktiran" @selected($lead->status=='kontaktiran')>Kontaktiran</option>
                    <option value="ponuda poslana" @selected($lead->status=='ponuda poslana')>Ponuda poslana</option>
                    <option value="pregovori" @selected($lead->status=='pregovori')>Pregovori</option>
                    <option value="zatvoren" @selected($lead->status=='zatvoren')>Zatvoren</option>
                    <option value="izgubljen" @selected($lead->status=='izgubljen')>Izgubljen</option>
                </select>

                <label class="block mb-2 font-semibold">Dodijeli članu tima</label>
                <select name="user_id" class="w-full border rounded p-2 mb-4">
                    <option value="">-- Niko --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected($lead->user_id==$user->id)>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>

                <label class="block mb-2 font-semibold">Ponuda (KM)</label>
                <input type="text" name="ponuda" value="{{ $lead->ponuda }}" class="w-full border rounded p-2 mb-4">

                <label class="block mb-2 font-semibold">Bilješke</label>
                <textarea name="biljeske" class="w-full border rounded p-2 mb-6 h-32">{{ $lead->biljeske }}</textarea>

                <button class="bg-emerald-500 text-white px-6 py-3 rounded">
                    Sačuvaj
                </button>

            </form>

        </div>
        <p class="mt-4">
            <a href="{{ route('admin.leads.index') }}" class="text-emerald-500 hover:underline">
                ← Povratak na listu leadova
            </a>
        </p>

    </div>

</div>

@endsection