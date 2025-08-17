@extends('admin.layout.master')


@section('content')
    <main>
        <h1>All Agents</h1>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; ">
            <thead>
                <tr>
                    <th style="border: 1px solid #ddd; padding: 8px; font-size: 18px;">#ID</th>
                    <th style="border: 1px solid #ddd; padding: 8px;font-size: 18px;">Name</th>
                    <th style="border: 1px solid #ddd; padding: 8px;font-size: 18px;">Email</th>
                    <th style="border: 1px solid #ddd; padding: 8px;font-size: 18px;">Phone</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($agents as $agent)
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;font-size: 16px;">{{ $agent->id }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; font-size: 16px;">{{ $agent->name }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; font-size: 16px;">{{ $agent->email }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; font-size: 16px;">{{ $agent->phone ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
