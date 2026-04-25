@extends('layouts.backend')

@section('title', $title)

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-briefcase"></i> {{ $title }}</h1>
        <div class="d-flex flex-wrap gap-2">
            @foreach($quickLinks as $link)
                <a href="{{ route($link['route']) }}" class="btn btn-custom-default">{{ $link['label'] }}</a>
            @endforeach
        </div>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border mb-4">
                <div class="content_wrapper" style="padding:20px;">
                    <p class="mb-0 text-muted">{{ $summary }}</p>
                </div>
            </div>

            <div class="row">
                @foreach($stats as $stat)
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card no-border h-100">
                            <div class="content_wrapper" style="padding:20px;">
                                <div class="text-muted text-uppercase" style="font-size:12px; letter-spacing:0.08em;">{{ $stat['label'] }}</div>
                                <div style="font-size:30px; font-weight:600; line-height:1.2; margin-top:8px;">{{ $stat['value'] }}</div>
                                <div class="text-muted" style="font-size:13px; margin-top:8px;">{{ $stat['note'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @foreach($sections as $section)
                <div class="card no-border mb-4">
                    <div class="content_wrapper" style="padding:20px;">
                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-3 gap-2">
                            <div>
                                <h4 class="mb-1">{{ $section['title'] }}</h4>
                                <p class="text-muted mb-0">{{ $section['description'] }}</p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        @foreach(array_keys($section['rows'][0] ?? ['No Data' => '']) as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($section['rows'] as $row)
                                        <tr>
                                            @foreach($row as $value)
                                                <td>{{ $value }}</td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-muted">No records available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection