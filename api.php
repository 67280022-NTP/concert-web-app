<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {

        // ---------------------------------------------------------------
        case 'me':
            $user = require_login_json($conn);
            echo json_encode(["ok" => true, "user" => $user]);
            break;

        // ---------------------------------------------------------------
        case 'logout':
            $_SESSION = [];
            session_destroy();
            echo json_encode(["ok" => true]);
            break;

        // ---------------------------------------------------------------
        // Which seats in this artist/round/zone are already booked?
        case 'check_seats':
            $user = require_login_json($conn);
            $artistId = (int) ($_GET['artist_id'] ?? 0);
            $round    = (int) ($_GET['round'] ?? 0);
            $zone     = strtoupper(trim($_GET['zone'] ?? ''));

            $stmt = $conn->prepare(
                "SELECT seat_label FROM booking_seats WHERE artist_id = ? AND round_id = ? AND seat_label LIKE ?"
            );
            $zoneLike = $zone . '-%';
            $stmt->bind_param("iis", $artistId, $round, $zoneLike);
            $stmt->execute();
            $res = $stmt->get_result();
            $taken = [];
            while ($row = $res->fetch_assoc()) {
                $taken[] = $row['seat_label'];
            }
            $stmt->close();
            echo json_encode(["ok" => true, "taken" => $taken]);
            break;

        // ---------------------------------------------------------------
        // Confirm a booking: validates seats are free, charges coins/cash,
        // writes bookings + booking_seats rows.
        case 'book':
            $user = require_login_json($conn);

            $artistId = (int) ($_POST['artist_id'] ?? 0);
            $round    = (int) ($_POST['round'] ?? 0);
            $zone     = strtoupper(trim($_POST['zone'] ?? ''));
            $seats    = json_decode($_POST['seats'] ?? '[]', true);
            $method   = in_array($_POST['payment_method'] ?? '', ['promptpay', 'card', 'coins'], true)
                        ? $_POST['payment_method'] : '';

            if (!$artistId || !isset(ROUND_NAMES[$round]) || !isset(ZONE_MULTIPLIER[$zone])
                || !is_array($seats) || count($seats) === 0 || !$method) {
                http_response_code(400);
                echo json_encode(["ok" => false, "error" => "ข้อมูลการจองไม่ครบถ้วน"]);
                break;
            }
            foreach ($seats as $s) {
                if (!is_string($s) || !preg_match('/^[A-Z]+-[A-Z0-9]+$/', $s)) {
                    http_response_code(400);
                    echo json_encode(["ok" => false, "error" => "รูปแบบที่นั่งไม่ถูกต้อง"]);
                    exit;
                }
            }

            $artistStmt = $conn->prepare("SELECT base_price, name FROM artists WHERE id = ?");
            $artistStmt->bind_param("i", $artistId);
            $artistStmt->execute();
            $artist = $artistStmt->get_result()->fetch_assoc();
            $artistStmt->close();
            if (!$artist) {
                http_response_code(404);
                echo json_encode(["ok" => false, "error" => "ไม่พบวงดนตรีนี้"]);
                break;
            }

            $unitPrice = zone_unit_price((int) $artist['base_price'], $zone);
            $rawTotal  = $unitPrice * count($seats);
            $fee       = $method === 'coins' ? 0 : PAYMENT_FEE_THB;
            $total     = $rawTotal + $fee;

            $conn->begin_transaction();
            try {
                // Lock and re-check seat availability inside the transaction to prevent
                // two people booking the same seat at once.
                $checkStmt = $conn->prepare(
                    "SELECT seat_label FROM booking_seats WHERE artist_id = ? AND round_id = ? AND seat_label IN ("
                    . implode(',', array_fill(0, count($seats), '?')) . ") FOR UPDATE"
                );
                $types = "ii" . str_repeat("s", count($seats));
                $params = array_merge([$artistId, $round], $seats);
                $checkStmt->bind_param($types, ...$params);
                $checkStmt->execute();
                $conflict = $checkStmt->get_result()->fetch_assoc();
                $checkStmt->close();
                if ($conflict) {
                    throw new Exception("ที่นั่ง {$conflict['seat_label']} เพิ่งถูกจองไปแล้ว กรุณาเลือกใหม่");
                }

                if ($method === 'coins') {
                    $userStmt = $conn->prepare("SELECT coins FROM users WHERE id = ? FOR UPDATE");
                    $userStmt->bind_param("i", $user['id']);
                    $userStmt->execute();
                    $coins = (int) $userStmt->get_result()->fetch_assoc()['coins'];
                    $userStmt->close();
                    if ($coins < $total) {
                        throw new Exception("Concert Coins ไม่เพียงพอ");
                    }
                    $deduct = $conn->prepare("UPDATE users SET coins = coins - ? WHERE id = ?");
                    $deduct->bind_param("ii", $total, $user['id']);
                    $deduct->execute();
                    $deduct->close();
                }

                $ticketCode = generate_ticket_code();
                $seatsStr   = implode(',', $seats);
                $insBooking = $conn->prepare(
                    "INSERT INTO bookings (ticket_code, user_id, artist_id, round_id, zone, seats, unit_price, total_price, payment_method)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $insBooking->bind_param(
                    "siiissiis",
                    $ticketCode, $user['id'], $artistId, $round, $zone, $seatsStr, $unitPrice, $total, $method
                );
                $insBooking->execute();
                $bookingId = $insBooking->insert_id;
                $insBooking->close();

                $insSeat = $conn->prepare(
                    "INSERT INTO booking_seats (booking_id, artist_id, round_id, seat_label) VALUES (?, ?, ?, ?)"
                );
                foreach ($seats as $s) {
                    $insSeat->bind_param("iiis", $bookingId, $artistId, $round, $s);
                    $insSeat->execute();
                }
                $insSeat->close();

                $conn->commit();

                echo json_encode(["ok" => true, "booking" => [
                    "id" => $bookingId,
                    "ticket_code" => $ticketCode,
                    "band_name" => $artist['name'],
                    "round" => $round,
                    "zone" => $zone,
                    "seats" => $seats,
                    "total_price" => $total,
                ]]);
            } catch (Exception $e) {
                $conn->rollback();
                http_response_code(409);
                echo json_encode(["ok" => false, "error" => $e->getMessage()]);
            }
            break;

        // ---------------------------------------------------------------
        case 'tickets':
            $user = require_login_json($conn);
            $stmt = $conn->prepare(
                "SELECT b.id, b.ticket_code, b.round_id, b.zone, b.seats, b.total_price, b.status, b.created_at,
                        a.name AS band_name, a.venue
                 FROM bookings b JOIN artists a ON a.id = b.artist_id
                 WHERE b.user_id = ? AND b.status != 'transferred'
                 ORDER BY b.created_at DESC"
            );
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();
            $res = $stmt->get_result();
            $tickets = [];
            while ($row = $res->fetch_assoc()) {
                $row['round_label'] = ROUND_NAMES[(int) $row['round_id']]['label'] ?? '';
                $row['seats'] = explode(',', $row['seats']);
                $tickets[] = $row;
            }
            $stmt->close();
            echo json_encode(["ok" => true, "tickets" => $tickets]);
            break;

        // ---------------------------------------------------------------
        // Start a transfer: recipient identified by email. Booking is held as
        // 'pending_transfer' until the recipient accepts it from their own account.
        case 'transfer_request':
            $user = require_login_json($conn);
            $bookingId = (int) ($_POST['booking_id'] ?? 0);
            $toEmail   = trim($_POST['to_email'] ?? '');

            if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(["ok" => false, "error" => "กรุณาระบุอีเมลผู้รับที่ถูกต้อง"]);
                break;
            }
            if (strcasecmp($toEmail, $user['email']) === 0) {
                http_response_code(400);
                echo json_encode(["ok" => false, "error" => "ไม่สามารถโอนตั๋วให้ตัวเองได้"]);
                break;
            }

            $own = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ? AND status = 'confirmed'");
            $own->bind_param("ii", $bookingId, $user['id']);
            $own->execute();
            if (!$own->get_result()->fetch_assoc()) {
                http_response_code(404);
                echo json_encode(["ok" => false, "error" => "ไม่พบตั๋วนี้ในบัญชีของคุณ"]);
                $own->close();
                break;
            }
            $own->close();

            $conn->begin_transaction();
            $ins = $conn->prepare("INSERT INTO ticket_transfers (booking_id, from_user_id, to_email) VALUES (?, ?, ?)");
            $ins->bind_param("iis", $bookingId, $user['id'], $toEmail);
            $ins->execute();
            $ins->close();
            $upd = $conn->prepare("UPDATE bookings SET status = 'pending_transfer' WHERE id = ?");
            $upd->bind_param("i", $bookingId);
            $upd->execute();
            $upd->close();
            $conn->commit();

            echo json_encode(["ok" => true]);
            break;

        // ---------------------------------------------------------------
        // Tickets someone has sent to *my* email, waiting for me to accept
        case 'transfer_incoming':
            $user = require_login_json($conn);
            $stmt = $conn->prepare(
                "SELECT t.id AS transfer_id, b.id AS booking_id, a.name AS band_name, b.zone, b.seats
                 FROM ticket_transfers t
                 JOIN bookings b ON b.id = t.booking_id
                 JOIN artists a ON a.id = b.artist_id
                 WHERE t.to_email = ? AND t.status = 'pending'"
            );
            $stmt->bind_param("s", $user['email']);
            $stmt->execute();
            $res = $stmt->get_result();
            $incoming = [];
            while ($row = $res->fetch_assoc()) {
                $row['seats'] = explode(',', $row['seats']);
                $incoming[] = $row;
            }
            $stmt->close();
            echo json_encode(["ok" => true, "incoming" => $incoming]);
            break;

        // ---------------------------------------------------------------
        case 'transfer_accept':
            $user = require_login_json($conn);
            $transferId = (int) ($_POST['transfer_id'] ?? 0);

            $stmt = $conn->prepare(
                "SELECT booking_id FROM ticket_transfers WHERE id = ? AND to_email = ? AND status = 'pending'"
            );
            $stmt->bind_param("is", $transferId, $user['email']);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$row) {
                http_response_code(404);
                echo json_encode(["ok" => false, "error" => "ไม่พบรายการโอนตั๋วนี้"]);
                break;
            }

            $conn->begin_transaction();
            $upd1 = $conn->prepare("UPDATE ticket_transfers SET status = 'accepted' WHERE id = ?");
            $upd1->bind_param("i", $transferId);
            $upd1->execute();
            $upd1->close();
            $upd2 = $conn->prepare("UPDATE bookings SET user_id = ?, status = 'confirmed' WHERE id = ?");
            $upd2->bind_param("ii", $user['id'], $row['booking_id']);
            $upd2->execute();
            $upd2->close();
            $conn->commit();

            echo json_encode(["ok" => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(["ok" => false, "error" => "unknown action"]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "เกิดข้อผิดพลาดในระบบ"]);
}
