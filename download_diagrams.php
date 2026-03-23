<?php

$diagrams = [
    'use_case.png' => "flowchart LR\n    A[Patient] --> B((Register/Login))\n    A --> C((Browse Doctors))\n    A --> D((Book Appointment))\n    E[Doctor] --> B\n    E --> F((Manage Schedule))\n    E --> G((Update Appointment Status))\n    H[Admin] --> B\n    H --> I((Manage Departments))\n    H --> J((Manage Doctors))",

    'architecture.png' => "flowchart TD\n    Client[Browser UI] -->|HTTP| Controller[Laravel Controllers]\n    Controller --> Model[Eloquent Models]\n    Model --> DB[(MySQL Database)]\n    Controller --> View[Blade Views]\n    View --> Client",

    'class_diagram.png' => "classDiagram\n    class User {\n        +id : int\n        +name : string\n        +email : string\n        +role : varchar\n    }\n    class Doctor {\n        +id : int\n        +user_id : int\n        +department_id : int\n    }\n    class Department {\n        +id : int\n        +name : string\n    }\n    class Appointment {\n        +id : int\n        +patient_id : int\n        +doctor_id : int\n        +status : string\n    }\n    class Schedule {\n        +id : int\n        +doctor_id : int\n        +date : date\n    }\n    User \"1\" -- \"1\" Doctor\n    User \"1\" -- \"*\" Appointment\n    Department \"1\" -- \"*\" Doctor\n    Doctor \"1\" -- \"*\" Schedule\n    Doctor \"1\" -- \"*\" Appointment",

    'er_diagram.png' => "erDiagram\n    USER ||--o| DOCTOR : \"is\"\n    USER ||--o{ APPOINTMENT : \"books\"\n    DEPARTMENT ||--o{ DOCTOR : \"has\"\n    DOCTOR ||--o{ SCHEDULE : \"sets\"\n    DOCTOR ||--o{ APPOINTMENT : \"receives\"",

    'sequence.png' => "sequenceDiagram\n    actor Patient\n    participant View\n    participant Controller\n    participant DB\n    Patient->>View: Select Doctor\n    View->>Controller: GET /get-slots\n    Controller->>DB: Query DB\n    DB-->>Controller: Result\n    Controller-->>View: JSON\n    Patient->>View: Book Slot\n    View->>Controller: POST /bookings\n    Controller->>DB: Save\n    DB-->>Controller: Success\n    Controller-->>View: Redirect",

    'pipeline.png' => "flowchart LR\n    A[Requirement Analysis] --> B[Database Design]\n    B --> C[Backend Dev]\n    C --> D[Frontend Dev]\n    D --> E[Testing]\n    E --> F[Deployment]",
];

foreach ($diagrams as $filename => $code) {
    // Generate valid mermaid.ink URL
    $payload = json_encode(['code' => $code, 'mermaid' => '{"theme": "default"}']);
    $encoded = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    $url = 'https://mermaid.ink/img/'.$encoded;

    $ch = curl_init($url);
    $fp = fopen(__DIR__.'/Doctor_Appointment_FSD_Report/'.$filename, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    echo "Downloading {$filename}...\n";
    curl_exec($ch);
    $error = curl_error($ch);
    if ($error) {
        echo "Error: $error\n";
    }
    curl_close($ch);
    fclose($fp);
}
echo "Done.\n";
