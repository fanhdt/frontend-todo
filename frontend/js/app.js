const api = axios.create({ baseURL: `${API_URL}/api/` });

// Sisipkan token di setiap request
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token');
    if (token) config.headers.Authorization = `Bearer ${token}`;
    return config;
});

const $ = (id) => document.getElementById(id);

let isRegister = false;

function showMessage(text = '', success = false) {
    $('message').textContent = text;
    $('message').hidden = !text;
    $('message').classList.toggle('success', success);
}

function showAuth() {
    $('auth-view').hidden = false;
    $('todo-view').hidden = true;
    $('todo-list').replaceChildren();
}

function showError(error) {
    // Session habis: kembali ke halaman login
    if (error.response?.status === 401) {
        localStorage.removeItem('token');
        showAuth();
    }
    showMessage(error.response?.data?.message || 'Tidak dapat terhubung ke server');
}

function setMode(register) {
    isRegister = register;
    $('auth-title').textContent = register ? 'Register' : 'Login';
    $('auth-submit').textContent = register ? 'Daftar' : 'Login';
    $('switch-text').textContent = register ? 'Sudah punya akun?' : 'Belum punya akun?';
    $('switch-mode').textContent = register ? 'Login' : 'Register';
    $('password').autocomplete = register ? 'new-password' : 'current-password';
}

async function showTodos(username) {
    $('auth-view').hidden = true;
    $('todo-view').hidden = false;
    $('user-name').textContent = username;
    await loadTodos();
}

async function loadTodos() {
    const { data } = await api.get('todos');
    $('todo-list').replaceChildren(...data.todos.map(createItem));
    $('empty').hidden = data.todos.length > 0;
}

// textContent dipakai (bukan innerHTML) supaya aman dari XSS
function createItem(todo) {
    const li = document.createElement('li');
    li.classList.toggle('done', Boolean(todo.is_done));

    const check = document.createElement('input');
    check.type = 'checkbox';
    check.checked = Boolean(todo.is_done);
    check.onchange = () => action(() => api.put(`todos/${todo.id}`, { is_done: check.checked }));

    const title = document.createElement('span');
    title.textContent = todo.title;

    const edit = document.createElement('button');
    edit.className = 'link';
    edit.textContent = 'Edit';
    edit.onclick = () => {
        const value = prompt('Ubah tugas:', todo.title);
        if (value !== null) action(() => api.put(`todos/${todo.id}`, { title: value }));
    };

    const remove = document.createElement('button');
    remove.className = 'link delete';
    remove.textContent = 'Hapus';
    remove.onclick = () => {
        if (confirm('Hapus tugas ini?')) action(() => api.delete(`todos/${todo.id}`));
    };

    li.append(check, title, edit, remove);
    return li;
}

// Jalankan request lalu muat ulang daftar
async function action(request) {
    showMessage();
    try {
        await request();
        await loadTodos();
    } catch (error) {
        showError(error);
        if (error.response?.status !== 401) loadTodos().catch(showError);
    }
}

$('switch-mode').onclick = () => {
    showMessage();
    setMode(!isRegister);
};

$('auth-form').onsubmit = async (event) => {
    event.preventDefault();
    showMessage();
    $('auth-submit').disabled = true;

    const payload = { username: $('username').value, password: $('password').value };

    try {
        const { data } = await api.post(isRegister ? 'register' : 'login', payload);
        $('password').value = '';
        if (isRegister) {
            setMode(false);
            showMessage(data.message, true);
        } else {
            localStorage.setItem('token', data.token);
            $('auth-form').reset();
            await showTodos(data.username);
        }
    } catch (error) {
        showError(error);
    } finally {
        $('auth-submit').disabled = false;
    }
};

$('todo-form').onsubmit = (event) => {
    event.preventDefault();
    action(async () => {
        await api.post('todos', { title: $('todo-title').value });
        $('todo-title').value = '';
    });
};

$('logout').onclick = async () => {
    try {
        await api.post('logout');
        localStorage.removeItem('token');
        showMessage();
        showAuth();
    } catch (error) {
        showError(error);
    }
};

// Saat halaman dibuka: cek apakah masih login
(async () => {
    try {
        const { data } = await api.get('me');
        await showTodos(data.username);
    } catch (error) {
        showAuth();
        if (error.response?.status !== 401) showError(error);
    }
})();
