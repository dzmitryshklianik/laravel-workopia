<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Workopia Job Application</title>
    </head>
    <body>
        <p>
            There has been a new job application to your Workopia Listing.
        </p>

        <p><strong>Job Title: </strong>{{$job->title}}</p>

        <p><strong>Application Details: </strong></p>

        <p><strong>Full Name: </strong>{{$application->full_name}}</p>
        <p><strong>Phone: </strong>{{$application->contact_phone}}</p>
        <p><strong>Email: </strong>{{$application->contact_email}}</p>
        <p><strong>Message: </strong>{{$application->message}}</p>
        <p><strong>Location: </strong>{{$application->location}}</p>

        <p>
            Login to  your Workopia account to view the application.
        </p>
    </body>
</html>
