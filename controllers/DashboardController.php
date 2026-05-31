<?php

namespace controllers;

use core\Auth;
use models\AppointmentModel;
use models\DoctorModel;
use models\PrescriptionModel;
use models\UserModel;

class DashboardController extends BaseController
{
    public function indexAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $role = Auth::role();

        if ($role === 'admin') {
            $userModel = new UserModel();
            $apptModel = new AppointmentModel();

            $this->render('dashboard/admin', [
                'pageTitle' => 'Admin Dashboard',
                'userCounts' => $userModel->countByRole(),
                'appointmentsToday' => $apptModel->countTodayAll(),
                'weeklyStatus' => $apptModel->countThisWeekByStatus(),
                'recentAppointments' => $apptModel->getRecentAll(5),
            ]);
            return;
        }

        if ($role === 'doctor') {
            $doctorModel = new DoctorModel();
            $apptModel = new AppointmentModel();

            $doctor = $doctorModel->findByUserId((int) Auth::currentUser()['id']);
            if (!$doctor) {
                setFlash('warning', 'Doctor profile is not configured yet.');
                $this->redirectTo('doctors', 'index');
            }

            $doctorId = (int) $doctor['id'];

            $this->render('dashboard/doctor', [
                'pageTitle' => 'Doctor Dashboard',
                'todayAppointments' => $apptModel->getTodayByDoctor($doctorId),
                'monthlyTotal' => $apptModel->countDoctorMonthly($doctorId),
                'pendingTotal' => $apptModel->countDoctorByStatus($doctorId, 'pending'),
                'completedTotal' => $apptModel->countDoctorByStatus($doctorId, 'completed'),
                'upcomingAppointments' => $apptModel->getUpcomingByDoctor($doctorId, 5),
            ]);
            return;
        }

        $apptModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();
        $patientId = (int) Auth::currentUser()['id'];
        $activeAppointments = $apptModel->getActiveForPatient($patientId);

        $this->render('dashboard/patient', [
            'pageTitle' => 'Patient Dashboard',
            'activeAppointments' => $activeAppointments,
            'activeCount' => count($activeAppointments),
            'completedCount' => $apptModel->countCompletedByPatient($patientId),
            'prescriptionCount' => $prescriptionModel->countByPatient($patientId),
            'nextAppointment' => $apptModel->getNextUpcomingForPatient($patientId),
        ]);
    }
}

