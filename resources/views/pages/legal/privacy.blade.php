@extends('layouts.app')

@section('content')
    <x-sections.legal-document
        breadcrumb="Privacy Policy"
        :doc="$doc"
        :reviewNotice="$reviewNotice"
        :lastUpdated="$lastUpdated"
        otherLabel="Terms & Conditions"
        otherRoute="legal.terms"
    />
@endsection
