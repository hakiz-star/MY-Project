<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Project;
use App\Services\ProjectValidator;
use App\Support\Flash;
use App\Support\View;

final class ProjectController {
    private const BASE = '/Mini-spms-secured/public';

    public function index(): void {
        $flash  = Flash::get();
        $errors = Flash::errors();
        $old    = Flash::old();

        $editId  = (int)($_GET['edit'] ?? 0);
        $editing = $editId ? Project::find($editId) : null;

        View::render('projects/index', [
            'title'    => 'Mini SPMS',
            'flash'    => $flash,
            'errors'   => $errors,
            'old'      => $old,
            'editing'  => $editing,
            'projects' => Project::all(),
            'counts'   => Project::counts(),
        ]);
    }

    public function save(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/', true, 303);
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        [$data, $errors] = ProjectValidator::validate($_POST);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . self::BASE . '/' . ($id ? "?edit={$id}" : ''), true, 303);
            exit;
        }

        if ($id) {
            $changed = Project::update($id, $data);
            Flash::set(
                $changed ? 'success' : 'info',
                $changed ? 'Project updated.' : 'Nothing changed.'
            );
        } else {
            $newId = Project::create($data);
            Flash::set('success', "Project #{$newId} created.");
        }

        header('Location: ' . self::BASE . '/', true, 303);
        exit;
    }

    public function delete(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        $id      = (int)($_POST['id'] ?? 0);
        $removed = $id > 0 ? Project::delete($id) : 0;

        Flash::set(
            $removed ? 'success' : 'error',
            $removed ? 'Project deleted.' : 'Project not found.'
        );

        header('Location: ' . self::BASE . '/', true, 303);
        exit;
    }
}