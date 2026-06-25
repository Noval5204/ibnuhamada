@extends('layouts.app')

@section('title', 'Absensi')

@section('content')

<div class="container">

    <h2 style="margin-bottom:25px;">
        📋 Absensi {{ $kelasFormat }}
    </h2>

    @if(session('success'))
    <div style="
        background:#dcfce7;
        padding:15px;
        border-radius:12px;
        margin-bottom:20px;
        color:#166534;
        font-weight:bold;
    ">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ url('/absensi/store') }}" method="POST">

        @csrf

        <table style="
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:20px;
            overflow:hidden;
        ">

            <thead>

                <tr style="background:#166534;color:white;">

                    <th style="padding:15px;">
                        Nama Siswa
                    </th>

                    <th style="padding:15px;">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($siswa as $item)

                <tr style="border-bottom:1px solid #eee;">

                    <td style="padding:15px;">
                        {{ $item->nama }}
                    </td>

                    <td style="padding:15px;">

                        <select name="status[{{ $item->id }}]" style="
                                padding:10px 15px;
                                border-radius:10px;
                                border:1px solid #ccc;
                            ">

                            <option value="Hadir">
                                Hadir
                            </option>

                            <option value="Sakit">
                                Sakit
                            </option>

                            <option value="Izin">
                                Izin
                            </option>

                            <option value="Alpa">
                                Alpa
                            </option>

                        </select>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <br>

        <button type="submit" style="
                background:#16a34a;
                color:white;
                border:none;
                padding:14px 30px;
                border-radius:50px;
                font-weight:bold;
                cursor:pointer;
            ">
            💾 Simpan Absensi
        </button>

    </form>

</div>

@endsection