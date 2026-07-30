@extends('layouts.app')

@section('title', 'Ahmad Ludfi Ikhwana | Senior Software Engineer & Backend Developer')

@section('content')
    @include('components.hero-section')
    @include('components.stats-section')
    @include('components.about-section')
    @include('components.skills-section')
    @include('components.experience-section')
    @include('components.projects-section')
    @include('components.certificates-section')
    @include('components.contact-section')
@endsection
