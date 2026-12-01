@extends('errors::minimal')

@section('title', 'Too Many Requests')
@section('code', '429')
@section('message', 'Too many requests')
@section('detail', 'You have sent several requests in a short time. Please wait a minute and try again.')
