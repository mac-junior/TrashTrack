TrashTrack API Documentation

Base URL: http://localhost/trashtrack/
Content-Type: application/json

Authentication
POST /auth/login

Description: Login a user and get an auth token.

Request Body:

{
  "email": "user@example.com",
  "password": "secret"
}

Response:

{
  "status": "success",
  "token": "<jwt_token>",
  "user": {
    "id": 1,
    "name": "Mac Junior",
    "role": "citizen"
  }
}

Errors:

401 Unauthorized: Invalid credentials

POST /auth/logout

Description: Logout the user (invalidate session/token).

Headers:
Authorization: Bearer <token>

Response:

{
  "status": "success",
  "message": "Logged out successfully"
}
Dashboard
GET /dashboard/map_data

Description: Fetch geolocation data of complaints for the map.

Headers:
Authorization: Bearer <token>

Response:

{
  "status": "success",
  "data": [
    {
      "complaint_id": 123,
      "lat": 12.3456,
      "lng": 78.9012,
      "status": "pending"
    }
  ]
}
GET /dashboard/metrics

Description: Fetch dashboard metrics (number of complaints, status counts, etc.).

Headers:
Authorization: Bearer <token>

Response:

{
  "status": "success",
  "data": {
    "total_complaints": 120,
    "resolved": 80,
    "pending": 40
  }
}
Reports
POST /reports/create_report

Description: Create a new complaint/report.

Headers:
Authorization: Bearer <token>

Request Body:

{
  "title": "Garbage dump in park",
  "description": "Large pile of garbage near the playground",
  "lat": 12.3456,
  "lng": 78.9012,
  "image": "base64string_or_file_url"
}

Response:

{
  "status": "success",
  "report_id": 101,
  "message": "Report created"
}
GET /reports/get_reports

Description: Fetch all complaints/reports.

Headers:
Authorization: Bearer <token>

Response:

{
  "status": "success",
  "data": [
    {
      "id": 101,
      "title": "Garbage dump in park",
      "status": "pending",
      "lat": 12.3456,
      "lng": 78.9012
    }
  ]
}
POST /reports/update_report_status

Description: Update the status of a complaint/report (e.g., resolved).

Headers:
Authorization: Bearer <token>

Request Body:

{
  "report_id": 101,
  "status": "resolved"
}

Response:

{
  "status": "success",
  "message": "Report status updated"
}
Routes (Garbage collection / delivery routes)
POST /routes/create_route

Description: Create a new route for garbage collection.

Headers:
Authorization: Bearer <token>

Request Body:

{
  "route_name": "Zone A - Morning",
  "assigned_to": 3,
  "stops": [
    {"lat": 12.34, "lng": 78.90},
    {"lat": 12.35, "lng": 78.91}
  ]
}

Response:

{
  "status": "success",
  "route_id": 55,
  "message": "Route created"
}
GET /routes/get_routes

Description: Get all routes.

Headers:
Authorization: Bearer <token>

Response:

{
  "status": "success",
  "data": [
    {
      "route_id": 55,
      "route_name": "Zone A - Morning",
      "assigned_to": 3
    }
  ]
}
POST /routes/assign_reports

Description: Assign complaints/reports to a specific route.

Headers:
Authorization: Bearer <token>

Request Body:

{
  "route_id": 55,
  "report_ids": [101, 102, 103]
}

Response:

{
  "status": "success",
  "message": "Reports assigned to route"
}

✅ Tips for frontend team

Always include Authorization: Bearer <token> header for protected routes.

Latitude/longitude must be numbers.

Images can be base64 strings or file URLs depending on your upload logic.