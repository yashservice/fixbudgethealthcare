<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Fix Budget Health Care is a service-based social initiative aimed at freeing the common people of Chhattisgarh from the troubles they face during medical treatment. This is not a company but a public welfare campaign where we help patients without charging any fees.">
    <meta name="keywords"
        content="Fix Budget Health Care, free healthcare support Chhattisgarh, social healthcare initiative India, patient guidance services, transparent medical treatment, no cost patient assistance, medical help for poor patients, trusted healthcare assistance, hospital cost transparency, medical guidance for families, avoid medical scams India, patient advocacy services, health support initiative, non-profit health support, hospital help Chhattisgarh">
    <meta name="author" content="Fixbudget">
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <title>Fix Budget Healthcare Login</title>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet">
    @include('layouts.authentication.css')
</head>

<body>
    @yield('main_content')
    @include('layouts.authentication.scripts')
</body>

</html>
