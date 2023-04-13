@extends('layouts.app')

@section('content')
    <head>
        <title>Contact Us</title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }
            h1 {
                color: #007bff;
                font-size: 2.5em;
                margin-bottom: 20px;
            }
            h2 {
                color: #343a40;
                font-size: 1.5em;
                margin-bottom: 10px;
            }
            p {
                color: #6c757d;
                font-size: 1.2em;
                line-height: 1.5em;
                margin-bottom: 20px;
            }
            ul {
                list-style-type: none;
                padding: 0;
            }
            li {
                margin-bottom: 10px;
            }
            li:before {
                content: "\2022";
                color: #007bff;
                font-weight: bold;
                display: inline-block;
                width: 1em;
                margin-left: -1em;
            }
        </style>
    </head>
    <body>
        <div>
            <h1>Contact Us</h1>
            <h2>Contact Information</h2>
			<p>Feel free to contact us with any questions or concerns.</p>
			<p>Phone: 555-555-5555</p>
			<p>Email: info@ecommerceshop.com</p>
			<p>Address: 123 Main St, Anytown, USA 12345</p>
        </div>
    </body>
</html>
@endsection