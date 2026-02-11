<?php
// app/Enums/ApplicationStatus.php
namespace App\Enums;

enum ApplicationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Received = 'received';
    case InReview = 'in_review';
    case MissingDocs = 'missing_docs';
    case Validated = 'validated';
    case AppointmentRequired = 'appointment_required';
    case AppointmentBooked = 'appointment_booked';
    case BiometricsDone = 'biometrics_done';
    case SentToConsulate = 'sent_to_consulate';
    case DecisionMade = 'decision_made';
    case ReadyForPickup = 'ready_for_pickup';
    case Delivered = 'delivered';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
}
