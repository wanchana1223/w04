@extends('layouts.main')

@section('title', 'หน้าแรก - ชุมชนและกิจกรรม')

@section('content')
    <h1 class="text-2xl font-bold mb-4 mt-6">🏡 รายชื่อชุมชน</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($communities as $community)
            <div class="bg-blue-50 p-4 rounded border border-blue-200 shadow-sm">
                <h2 class="text-xl font-bold text-blue-700">{{ $community->name }}</h2>
                <p><strong>จังหวัด:</strong> {{ $community->province }}</p>
                <p><strong>อำเภอ:</strong> {{ $community->district }}</p>
            </div>
        @endforeach
    </div>

    <h1 class="text-2xl font-bold mb-4 mt-10">🏃‍♂️ กิจกรรมที่น่าสนใจ</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($activities as $activity)
            <div class="bg-green-50 p-4 rounded border border-green-200 shadow-sm">
                <h2 class="text-xl font-bold text-green-700">{{ $activity->name }}</h2>
                <p><strong>วันที่จัดกิจกรรม:</strong> {{ $activity->date }}</p>
            </div>
        @endforeach
    </div>
@endsection