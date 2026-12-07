@extends('layouts.app')

@section('content')
    <x-sections.legal-document
        breadcrumb="Terms & Conditions"
        :doc="$doc"
        :reviewNotice="$reviewNotice"
        :lastUpdated="$lastUpdated"
        otherLabel="Privacy Policy"
        otherRoute="legal.privacy"
    />
@endsection
