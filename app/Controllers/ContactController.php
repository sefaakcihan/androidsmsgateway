<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\ContactModel;
use App\Models\GroupModel;
use App\Services\ContactImportService;
use App\Services\ExcelExportService;

final class ContactController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();

        $this->render('contacts.list', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'contacts' => (new ContactModel())->allByUser((int) $user['id']),
            'groups' => (new GroupModel())->allByUser((int) $user['id']),
        ]);
    }

    public function create(): void
    {
        $user = Auth::requireUser();

        $this->render('contacts.create', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'groups' => (new GroupModel())->allByUser((int) $user['id']),
            'contact' => null,
            'selectedGroupId' => 0,
            'formAction' => route_url('/contacts'),
            'submitLabel' => 'Kişiyi Kaydet',
            'pageTitle' => 'Kişi Ekle',
            'pageDescription' => 'Yeni rehber kaydını ayrı bir ekranda oluşturun.',
        ]);
    }

    public function template(Request $request): void
    {
        Auth::requireUser();

        (new ExcelExportService())->download(
            'rehber-sablonu.xlsx',
            ['first_name', 'last_name', 'phone_number', 'group'],
            []
        );
    }

    public function store(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $phoneNumber = preg_replace('/[^\d\+]/', '', (string) $request->input('phone_number'));

        if ($phoneNumber === '') {
            Session::flash('error', 'Telefon numarası zorunludur.');
            $this->redirect('/contacts/create');
        }

        $contactId = (new ContactModel())->create([
            'user_id' => (int) $user['id'],
            'first_name' => trim((string) $request->input('first_name')),
            'last_name' => trim((string) $request->input('last_name')),
            'phone_number' => $phoneNumber,
        ]);

        (new GroupModel())->syncSingleGroup(
            $contactId,
            (int) $user['id'],
            (int) $request->input('group_id', 0) > 0 ? (int) $request->input('group_id') : null
        );

        Session::flash('success', 'Kişi eklendi.');
        $this->redirect('/contacts');
    }

    public function edit(Request $request, string $id): void
    {
        $user = Auth::requireUser();
        $contact = (new ContactModel())->findOwned((int) $id, (int) $user['id']);

        if ($contact === null) {
            Session::flash('error', 'Kişi bulunamadı.');
            $this->redirect('/contacts');
        }

        $groupModel = new GroupModel();

        $this->render('contacts.edit', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'groups' => $groupModel->allByUser((int) $user['id']),
            'contact' => $contact,
            'selectedGroupId' => $groupModel->firstGroupIdForContact((int) $contact['id'], (int) $user['id']) ?? 0,
            'formAction' => route_url('/contacts/' . $contact['id']),
            'submitLabel' => 'Değişiklikleri Kaydet',
            'pageTitle' => 'Kişiyi Düzenle',
            'pageDescription' => 'Mevcut rehber kaydını güncelleyin.',
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $contactId = (int) $id;
        $contactModel = new ContactModel();
        $contact = $contactModel->findOwned($contactId, (int) $user['id']);

        if ($contact === null) {
            Session::flash('error', 'Kişi bulunamadı.');
            $this->redirect('/contacts');
        }

        $phoneNumber = preg_replace('/[^\d\+]/', '', (string) $request->input('phone_number'));

        if ($phoneNumber === '') {
            Session::flash('error', 'Telefon numarası zorunludur.');
            $this->redirect('/contacts/' . $contactId . '/edit');
        }

        $contactModel->updateOwned($contactId, (int) $user['id'], [
            'first_name' => trim((string) $request->input('first_name')),
            'last_name' => trim((string) $request->input('last_name')),
            'phone_number' => $phoneNumber,
        ]);

        (new GroupModel())->syncSingleGroup(
            $contactId,
            (int) $user['id'],
            (int) $request->input('group_id', 0) > 0 ? (int) $request->input('group_id') : null
        );

        Session::flash('success', 'Kişi güncellendi.');
        $this->redirect('/contacts');
    }

    public function destroy(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $contactId = (int) $id;
        $contact = (new ContactModel())->findOwned($contactId, (int) $user['id']);

        if ($contact === null) {
            Session::flash('error', 'Kişi bulunamadı.');
            $this->redirect('/contacts');
        }

        (new GroupModel())->removeAllForContact($contactId);
        (new ContactModel())->deleteOwned($contactId, (int) $user['id']);
        Session::flash('success', 'Kişi silindi.');
        $this->redirect('/contacts');
    }

    public function createGroup(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $name = trim((string) $request->input('name'));

        if ($name === '') {
            Session::flash('error', 'Grup adı zorunludur.');
            $this->redirect('/contacts');
        }

        (new GroupModel())->create((int) $user['id'], $name);
        Session::flash('success', 'Grup oluşturuldu.');
        $this->redirect('/contacts');
    }

    public function import(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();

        try {
            $count = (new ContactImportService())->import(
                $request->file('contacts_file') ?? [],
                (int) $user['id'],
                (int) $request->input('group_id', 0) > 0 ? (int) $request->input('group_id') : null
            );

            Session::flash('success', $count . ' kişi içe aktarıldı.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }

        $this->redirect('/contacts');
    }
}
