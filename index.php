<?php

$sessionId = $_POST["sessionId"];
$serviceCode = $_POST["serviceCode"];
$text = $_POST["text"];

$level = explode("*", $text);


// ===============================
// WIDE LIST OF EVENTS (12 EVENTS)
// ===============================
$events = [
    1  => "Tech Innovators Summit",
    2  => "Afro Music Mega Concert",
    3  => "Luxury Gala Dinner",
    4  => "Business Networking Night",
    5  => "Wedding Reception",
    6  => "Birthday Celebration",
    7  => "Comedy Night Show",
    8  => "Movie Premiere",
    9  => "Fashion Runway Event",
    10 => "Corporate AGM Meeting",
    11 => "Award Night Ceremony",
    12 => "Charity Fundraising Dinner"
];


// ===============================
// VERY WIDE TABLE OPTIONS (15 Types)
// ===============================
$tables = [
    1  => ["name" => "Table for 1",         "price" => 15000],
    2  => ["name" => "Table for 2",         "price" => 30000],
    3  => ["name" => "Table for 3",         "price" => 45000],
    4  => ["name" => "Table for 4",         "price" => 60000],
    5  => ["name" => "Table for 5",         "price" => 75000],
    6  => ["name" => "Table for 6",         "price" => 90000],
    7  => ["name" => "Table for 8",         "price" => 120000],
    8  => ["name" => "Table for 10",        "price" => 150000],
    9  => ["name" => "Table for 12",        "price" => 180000],
    10 => ["name" => "VIP Table (4–6)",     "price" => 250000],
    11 => ["name" => "VVIP Gold Table",     "price" => 500000],
    12 => ["name" => "Platinum Lounge",     "price" => 900000],
    13 => ["name" => "Corporate Booth A",   "price" => 700000],
    14 => ["name" => "Corporate Booth B",   "price" => 1_000_000],
    15 => ["name" => "Premium Royal Suite", "price" => 2_000_000]
];


// ===============================
// ADD-ONS SELECTION
// ===============================
$addons = [
    1 => "Soft Drinks Package (+₦10,000)",
    2 => "Wine Package (+₦25,000)",
    3 => "Birthday Cake (+₦15,000)",
    4 => "Decorations (+₦20,000)",
    5 => "Photography (+₦40,000)",
    6 => "No Add-ons"
];


// ===============================
// USSD LOGIC FLOW
// ===============================


// LEVEL 0 — START SCREEN
if ($text == "") {
    $response  = "CON Welcome to Premium Event Reservation\n";
    $response .= "1. Continue\n";
}


// LEVEL 1 — SELECT EVENT
else if ($text == "1") {
    $response = "CON Select Event:\n";
    foreach ($events as $key => $event) {
        $response .= "$key. $event\n";
    }
}


// LEVEL 2 — SELECT TABLE TYPE
else if (count($level) == 2) {

    $eventId = $level[1];

    if (!isset($events[$eventId])) {
        $response = "END Invalid event selected.";
    } else {

        $response = "CON Event: " . $events[$eventId] . "\n";
        $response .= "Choose Table Type:\n";

        foreach ($tables as $key => $t) {
            $response .= "$key. " . $t["name"] . "\n";
        }
    }
}


// LEVEL 3 — NUMBER OF GUESTS
else if (count($level) == 3) {

    $response = "CON Enter Number of Guests:";
}


// LEVEL 4 — CUSTOMER FULL NAME
else if (count($level) == 4) {

    $response = "CON Enter Your Full Name:";
}


// LEVEL 5 — PHONE NUMBER
else if (count($level) == 5) {

    $response = "CON Enter Your Phone Number:";
}


// LEVEL 6 — SPECIAL REQUEST
else if (count($level) == 6) {
    $response = "CON Special Request? (0 to skip):";
}


// LEVEL 7 — ADD-ONS MENU
else if (count($level) == 7) {

    $response = "CON Select Add-ons:\n";
    foreach ($addons as $key => $name) {
        $response .= "$key. $name\n";
    }
}


// LEVEL 8 — FINAL CONFIRMATION
else if (count($level) == 8) {

    $eventId = $level[1];
    $tableId = $level[2];
    $guests  = $level[3];
    $name    = $level[4];
    $phone   = $level[5];
    $request = ($level[6] == "0") ? "None" : $level[6];
    $addonId = $level[7];

    $event   = $events[$eventId];
    $table   = $tables[$tableId];
    $addon   = $addons[$addonId];

    $reference = "REF" . rand(10000,99999);

    $response  = "CON Confirm Booking:\n";
    $response .= "Name: $name\n";
    $response .= "Phone: $phone\n";
    $response .= "Event: $event\n";
    $response .= "Table: " . $table["name"] . "\n";
    $response .= "Guests: $guests\n";
    $response .= "Request: $request\n";
    $response .= "Add-on: $addon\n";
    $response .= "Price: ₦" . number_format($table["price"], 2) . "\n";
    $response .= "Ref: $reference\n\n";
    $response .= "1. Confirm\n";
    $response .= "0. Cancel";
}


// LEVEL 9 — FINAL ACTION
else if (count($level) == 9) {

    $action = $level[8];

    if ($action == "1") {
        $response = "END 🎉 Booking Confirmed!\nYour reservation is secured.\nThank you.";
    } else {
        $response = "END Booking Canceled.";
    }
}


// INVALID
else {
    $response = "END Invalid input.";
}


// OUTPUT
header("Content-Type: text/plain");
echo $response;

?>
