@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-100">

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white min-h-screen">

            <div class="p-6 border-b border-slate-800">
                <h2 class="text-xl font-bold font-heading">
                    erezervacije
                </h2>
                <p class="text-xs text-slate-400 mt-1">admin panel</p>
            </div>

            <nav class="p-4 space-y-2">

                <a href="/admin/leads"
                    class="block px-4 py-3 rounded-xl bg-emerald-500 text-white font-medium">
                    Leadovi
                </a>

                <!-- future links -->
                <!--
                <a href="#" class="block px-4 py-3 rounded-xl hover:bg-slate-800">
                    Klijenti
                </a>
                -->
                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf

                    <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-xl hover:bg-slate-800 text-slate-300 hover:text-white transition">
                        Odjava
                    </button>
                </form>

            </nav>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="flex-1 p-10">

            <div class="max-w-7xl mx-auto">

                <!-- header -->
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-3xl font-bold font-heading">
                        Leadovi
                    </h1>

                    <div class="text-sm text-slate-500">
                        Ukupno: {{ $leads->total() }}
                    </div>
                </div>


                <!-- tabela -->
                <div class="bg-white rounded-2xl max-w-6xl shadow border border-slate-200 overflow-hidden">

                    <table class="w-full  text-sm">

                        <thead class="bg-slate-50 border-b">
                            <tr class="text-left text-slate-600">
                                <th class="px-6 py-4">Objekat</th>
                                <th class="px-6 py-4">Grad</th>
                                <th class="px-6 py-4">Kontakt</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Bilješke</th>
                                <th class="px-6 py-4">Ponuda</th>
                                <th class="px-6 py-4">Datum</th>
                                <th class="px-6 py-4 text-right">Akcija</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($leads as $lead)
                            <tr class="border-b hover:bg-slate-50 text-center">

                                <td class="px-6 py-4 font-semibold">
                                    {{ $lead->naziv_objekta }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $lead->grad }}
                                </td>

                                <td class="px-6 py-4">
                                    <div>{{ $lead->email }}</div>
                                    <div class="text-xs text-slate-400">
                                        {{ $lead->telefon }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs
                                            @if($lead->status=='novi') bg-blue-100 text-blue-700 @endif
                                            @if($lead->status=='kontaktiran') bg-yellow-100 text-yellow-700 @endif
                                            @if($lead->status=='ponuda poslana') bg-purple-100 text-purple-700 @endif
                                            @if($lead->status=='pregovori') bg-orange-100 text-orange-700 @endif
                                            @if($lead->status=='zatvoren') bg-green-100 text-green-700 @endif
                                            @if($lead->status=='izgubljen') bg-red-100 text-red-700 @endif
                                        ">
                                        {{ $lead->status ?? 'novi' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div>{{ $lead->biljeske }}</div>

                                </td>
                                <td class="px-6 py-4 ">
                                    <div>{{ $lead->ponuda }}</div>

                                </td>

                                <td class="px-6 py-4 text-slate-500">
                                    {{ $lead->created_at->format('d.m.Y') }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.leads.show',$lead->id) }}"
                                        class="bg-slate-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-700">
                                        Detalji
                                    </a>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

                <!-- pagination -->
                <div class="mt-8">
                    {{ $leads->links() }}
                </div>

            </div>

        </main>

    </div>

</div>

@endsection