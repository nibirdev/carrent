@extends('admin.layout.master')

@section('content')
    <div class="main">
        <div class="container my-5"
            style="margin-top: 100px; background: #f9f9f9; padding: 30px; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.1);">

            <h3
                style="font-size: 26px; font-weight: bold; margin-bottom: 20px; color: #2c3e50; text-align:center; letter-spacing: 1px;">
                🌐 Agent Applications
            </h3>

            <table class="table"
                style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <thead style="background: linear-gradient(90deg, #4e73df, #1cc88a); color: #fff;">
                    <tr>
                        <th style="padding: 14px; text-align: center;">#</th>
                        <th style="padding: 14px;">Name</th>
                        <th style="padding: 14px;">Email</th>
                        <th style="padding: 14px;">Phone</th>
                        <th style="padding: 14px;">NID/Passport</th>
                        <th style="padding: 14px;">Company</th>
                        <th style="padding: 14px;">Trade License</th>
                        <th style="padding: 14px;">Status</th>
                        <th style="padding: 14px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: all 0.3s;"
                            onmouseover="this.style.backgroundColor='#f4f8ff'"
                            onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 12px; text-align: center; font-weight: bold; color: #4e73df;">
                                {{ $app->id }}</td>
                            <td style="padding: 12px;">{{ $app->full_name }}</td>
                            <td style="padding: 12px; color: #3498db;">{{ $app->email }}</td>
                            <td style="padding: 12px;">{{ $app->phone }}</td>
                            <td style="padding: 12px;">{{ $app->nid_passport }}</td>
                            <td style="padding: 12px;">{{ $app->company_name ?? '-' }}</td>
                            <td style="padding: 12px;">
                                <a href="{{ asset('storage/' . $app->trade_license) }}" target="_blank">
                                    View File
                                </a>
                            </td>

                            <td style="padding: 12px;">
                                <span
                                    style="padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; 
                                    @if ($app->status === 'pending') background:#f6c23e; color:#fff; 
                                    @elseif($app->status === 'approved') background:#1cc88a; color:#fff; 
                                    @else background:#e74a3b; color:#fff; @endif">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                @if ($app->status === 'pending')
                                    <form method="POST" action="{{ route('admin.agent-approve', $app->id) }}"
                                        style="display: inline;">
                                        @csrf
                                        <button
                                            style="background:#1cc88a; color:#fff; border:none; padding:6px 14px; border-radius:6px; font-size:13px; cursor:pointer; transition:0.3s;"
                                            onmouseover="this.style.background='#17a673'"
                                            onmouseout="this.style.background='#1cc88a'">
                                            Approve
                                        </button>
                                    </form>
                                @else
                                    <small style="color:#888; font-style:italic;">No action</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
