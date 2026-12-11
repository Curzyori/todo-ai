<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class TodoController extends BaseController
{
    private const SESSION_KEY = 'todos';

    public function index(): string
    {
        $todos = $this->todos();

        return view('todo/index', [
            'todos'   => $todos,
            'total'   => count($todos),
            'done'    => count(array_filter($todos, static fn ($todo) => $todo['done'])),
            'error'   => session()->getFlashdata('error'),
            'oldTitle' => (string) (session()->getFlashdata('oldTitle') ?? ''),
        ]);
    }

    public function store(): RedirectResponse
    {
        $title = trim((string) $this->request->getPost('title'));

        if ($title === '') {
            return redirect()->to('/')
                ->with('error', 'Judul tugas tidak boleh kosong.')
                ->with('oldTitle', $title);
        }

        if (mb_strlen($title) > 120) {
            return redirect()->to('/')
                ->with('error', 'Judul tugas maksimal 120 karakter.')
                ->with('oldTitle', $title);
        }

        $todos   = $this->todos();
        $todos[] = [
            'id'    => random_int(1, PHP_INT_MAX),
            'title' => $title,
            'done'  => false,
        ];

        session()->set(self::SESSION_KEY, $todos);

        return redirect()->to('/');
    }

    public function toggle(int $id): RedirectResponse
    {
        $todos = $this->todos();

        foreach ($todos as &$todo) {
            if ($todo['id'] === $id) {
                $todo['done'] = ! $todo['done'];
                break;
            }
        }
        unset($todo);

        session()->set(self::SESSION_KEY, $todos);

        return redirect()->to('/');
    }

    public function delete(int $id): RedirectResponse
    {
        $todos = array_values(array_filter(
            $this->todos(),
            static fn ($todo) => $todo['id'] !== $id
        ));

        session()->set(self::SESSION_KEY, $todos);

        return redirect()->to('/');
    }

    /**
     * @return list<array{id:int,title:string,done:bool}>
     */
    private function todos(): array
    {
        $todos = session()->get(self::SESSION_KEY);

        return is_array($todos) ? $todos : [];
    }
}
