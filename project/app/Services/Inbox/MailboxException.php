<?php

namespace App\Services\Inbox;

use RuntimeException;

/** A mailbox problem whose message can be shown to the admin as it is. */
class MailboxException extends RuntimeException {}
