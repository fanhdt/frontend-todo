<?php
class TodoController
{
    private int $userId;

    public function __construct()
    {
        $this->userId = (int) Auth::user()['id']; // semua aksi wajib login
    }

    public function index(): void
    {
        Response::json(['todos' => Todo::allByUser($this->userId)]);
    }

    public function store(): void
    {
        $title = $this->validTitle(Request::text(Request::body(), 'title'));
        $id    = Todo::create($this->userId, $title);
        Response::json(['todo' => $this->findOrFail($id)], 201);
    }

    public function update(int $id): void
    {
        $data  = Request::body();
        $todo  = $this->findOrFail($id);
        $title = array_key_exists('title', $data) ? $this->validTitle(Request::text($data, 'title')) : $todo['title'];
        $done  = array_key_exists('is_done', $data) ? (int) (bool) $data['is_done'] : (int) $todo['is_done'];

        Todo::update($id, $this->userId, $title, $done);
        Response::json(['todo' => $this->findOrFail($id)]);
    }

    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        Todo::delete($id, $this->userId);
        Response::json(['message' => 'Todo dihapus']);
    }

    private function findOrFail(int $id): array
    {
        return Todo::find($id, $this->userId) ?? Response::json(['message' => 'Todo tidak ditemukan'], 404);
    }

    private function validTitle(string $title): string
    {
        $title = trim($title);
        if ($title === '' || !preg_match('/^.{1,255}$/us', $title)) {
            Response::json(['message' => 'Judul wajib diisi, maksimal 255 karakter'], 422);
        }
        return $title;
    }
}
