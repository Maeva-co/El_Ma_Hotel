<?php

namespace app\controllers;

use app\models\DashboardModel;

class DashboardController extends BaseController {

	public function index(): void {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return;
		}
		if (($user['role'] ?? '') !== 'Administrateur') {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$request = $this->app->request();
		$period = is_string($request->query->period ?? null) ? $request->query->period : 'month';
		if (!in_array($period, ['day', 'week', 'month', 'year', 'custom'], true)) {
			$period = 'month';
		}

		$today = date('Y-m-d');
		$dateStart = $today;
		$dateEnd = $today;

		if ($period === 'week') {
			$dateStart = date('Y-m-d', strtotime('monday this week'));
		} elseif ($period === 'month') {
			$dateStart = date('Y-m-01');
		} elseif ($period === 'year') {
			$dateStart = date('Y-01-01');
		} elseif ($period === 'custom') {
			$startValue = is_string($request->query->date_start ?? null) ? $request->query->date_start : '';
			$endValue = is_string($request->query->date_end ?? null) ? $request->query->date_end : '';
			if ($this->isValidDate($startValue) && $this->isValidDate($endValue) && $startValue <= $endValue) {
				$dateStart = $startValue;
				$dateEnd = $endValue;
			}
		}

		$model = new DashboardModel($this->app->db());
		$this->renderPage('tableau-de-bord', true, 'tableau-de-bord/index', [], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'todayOrders' => $model->todayOrders(),
			'revenue' => $model->revenue($dateStart, $dateEnd),
			'pendingOrders' => $model->pendingOrders($dateStart, $dateEnd),
			'revenueEvolution' => $model->revenueEvolution($dateStart, $dateEnd),
			'period' => $period,
			'dateStart' => $dateStart,
			'dateEnd' => $dateEnd
		]);
	}

	private function isValidDate(string $value): bool {
		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value, $parts)) return false;
		return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
	}
}
