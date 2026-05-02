<?php
class BookingController extends Controller
{
    private AssetModel $assetModel;
    private ReservationModel $reservationModel;
    private UserModel $userModel;
    private MonitorModel $monitorModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
        $this->reservationModel = new ReservationModel();
        $this->userModel = new UserModel();
        $this->monitorModel = new MonitorModel();
    }

    public function dashboard(): void
    {
        $this->requireLogin();
        $role = $_SESSION['role'];

        if ($role === 'admin') {
            $reservations = $this->reservationModel->getAllReservations();
            $this->render('admin/manage_booking.php', [
                'reservations' => $reservations,
            ]);
            return;
        }

        if ($role === 'pelanggan') {
            $user = $this->userModel->findById($_SESSION['user']);
            $history = $this->reservationModel->getReservationsByUser($_SESSION['user']);
            
            $total_reservations = count($history);
            $approved = count(array_filter($history, fn($r) => $r['status'] === 'approved'));
            $pending = count(array_filter($history, fn($r) => $r['status'] === 'pending'));
            $cancelled = count(array_filter($history, fn($r) => $r['status'] === 'cancel'));
            
            $recent = array_slice($history, 0, 5);
            
            $this->render('customer/dashboard.php', [
                'user' => $user,
                'stats' => [
                    'total_reservations' => $total_reservations,
                    'approved' => $approved,
                    'pending' => $pending,
                    'cancelled' => $cancelled,
                ],
                'recent_reservations' => $recent,
            ]);
            return;
        }

        if ($role === 'auditor') {
            $this->redirect('/auditor');
            return;
        }

        die('Role tidak dikenali.');
    }

    public function checkAvailability(): void
    {
        $this->requireRole(['pelanggan', 'admin', 'auditor']);
        $assets = [];
        $selectedDate = $_GET['tgl_reservasi'] ?? date('Y-m-d');

        if (!empty($_GET['tgl_reservasi'])) {
            $assets = $this->assetModel->getAvailableAssetsByDate($selectedDate);
        }

        $this->render('customer/check_availability.php', [
            'assets' => $assets,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function reserve(): void
    {
        $this->requireRole(['pelanggan']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCsrfToken()) {
                $this->setFlash('error', 'Sesi tidak valid. Silakan coba lagi.');
                $this->redirect('/availability');
                return;
            }

            $data = [
                'id_user' => $_SESSION['user'],
                'id_asset' => (int) ($_POST['id_asset'] ?? 0),
                'tgl_reservasi' => $_POST['tgl_reservasi'] ?? '',
                'jam_mulai' => $_POST['jam_mulai'] ?? '',
                'jam_selesai' => $_POST['jam_selesai'] ?? '',
            ];

            $validationError = $this->validateBookingData($data);
            if ($validationError) {
                $this->setFlash('error', $validationError);
                $this->redirect('/availability?tgl_reservasi=' . urlencode($data['tgl_reservasi']));
                return;
            }

            if ($this->reservationModel->checkConflict($data['id_asset'], $data['tgl_reservasi'], $data['jam_mulai'], $data['jam_selesai'])) {
                $this->setFlash('error', 'Jadwal bentrok. Silakan pilih slot lain.');
            } else {
                $this->reservationModel->createBooking($data);
                $this->setFlash('success', 'Booking berhasil dibuat. Tunggu persetujuan admin.');
            }
            $this->redirect('/availability?tgl_reservasi=' . urlencode($data['tgl_reservasi']));
            return;
        }

        $this->redirect('/availability');
    }

    private function validateBookingData(array $data): ?string
    {
        if (empty($data['id_asset']) || empty($data['tgl_reservasi']) || empty($data['jam_mulai']) || empty($data['jam_selesai'])) {
            return 'Semua field harus diisi.';
        }

        $today = date('Y-m-d');
        if ($data['tgl_reservasi'] < $today) {
            return 'Tanggal reservasi tidak boleh di masa lalu.';
        }

        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            return 'Jam selesai harus lebih besar dari jam mulai.';
        }

        if ($data['tgl_reservasi'] === $today) {
            $now = date('H:i');
            if ($data['jam_mulai'] < $now) {
                return 'Jam mulai tidak boleh di masa lalu.';
            }
        }

        return null;
    }

    public function history(): void
    {
        $this->requireRole(['pelanggan']);
        $history = $this->reservationModel->getReservationsByUser($_SESSION['user']);
        $this->render('customer/history.php', [
            'history' => $history,
        ]);
    }

    public function profile(): void
    {
        $this->requireRole(['admin', 'pelanggan', 'auditor']);
        $user = $this->userModel->findById($_SESSION['user']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
            if ($this->userModel->updateFoto($_SESSION['user'], $_FILES['foto'])) {
                $this->setFlash('success', 'Foto profil berhasil diperbarui.');
                $user = $this->userModel->findById($_SESSION['user']);
            } else {
                $this->setFlash('error', 'Gagal mengunggah foto. Pastikan file JPG/PNG kurang dari 2MB.');
            }
        }

        $this->render('admin/profile.php', [
            'user' => $user,
        ]);
    }

    public function auditorDashboard(): void
    {
        $this->requireRole(['auditor']);
        $stats = [
            'today' => $this->reservationModel->getBookedTodayCount(),
            'cancelled' => $this->reservationModel->getCancelledTodayCount(),
            'status_assets' => $this->monitorModel->getAssetStatusToday(),
            'trend_weekly' => $this->monitorModel->getWeeklyBookingTrend(),
            'trend_monthly' => $this->monitorModel->getMonthlyBookingTrend(),
            'audit_logs' => $this->reservationModel->getAuditLog(),
        ];

        $this->render('auditor/dashboard.php', $stats);
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    private function jsonResponse(bool $success, string $message, array $data = []): void
    {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
        exit;
    }

    public function approve(): void
    {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCsrfToken()) {
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(false, 'Sesi tidak valid. Silakan coba lagi.');
                }
                $this->setFlash('error', 'Sesi tidak valid. Silakan coba lagi.');
                $this->redirect('/dashboard');
                return;
            }
            $id_res = (int) ($_POST['id_res'] ?? 0);
            if ($id_res > 0) {
                $this->reservationModel->updateStatus($id_res, 'approved', $_SESSION['user']);
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(true, 'Reservasi berhasil disetujui.', ['status' => 'approved']);
                }
                $this->setFlash('success', 'Reservasi berhasil disetujui.');
            }
        }
        $this->redirect('/dashboard');
    }

    public function cancel(): void
    {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCsrfToken()) {
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(false, 'Sesi tidak valid. Silakan coba lagi.');
                }
                $this->setFlash('error', 'Sesi tidak valid. Silakan coba lagi.');
                $this->redirect('/dashboard');
                return;
            }
            $id_res = (int) ($_POST['id_res'] ?? 0);
            if ($id_res > 0) {
                $this->reservationModel->updateStatus($id_res, 'cancel', $_SESSION['user']);
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(true, 'Reservasi berhasil dibatalkan.', ['status' => 'cancel']);
                }
                $this->setFlash('success', 'Reservasi berhasil dibatalkan.');
            }
        }
        $this->redirect('/dashboard');
    }

    public function cancelBooking(): void
    {
        $this->requireRole(['pelanggan']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCsrfToken()) {
                $this->setFlash('error', 'Sesi tidak valid. Silakan coba lagi.');
                $this->redirect('/history');
                return;
            }
            $id_res = (int) ($_POST['id_res'] ?? 0);
            if ($id_res > 0) {
                $reservation = $this->reservationModel->findById($id_res);
                if ($reservation && $reservation['id_user'] == $_SESSION['user'] && $reservation['status'] === 'pending') {
                    $this->reservationModel->updateStatus($id_res, 'cancel', $_SESSION['user']);
                    $this->setFlash('success', 'Reservasi berhasil dibatalkan.');
                } else {
                    $this->setFlash('error', 'Reservasi tidak dapat dibatalkan.');
                }
            }
        }
        $this->redirect('/history');
    }
}
