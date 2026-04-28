<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生成绩</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin: 0 0 20px 0;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .btn-add {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-add:hover {
            background: #218838;
        }
        .search-form {
            display: flex;
            gap: 10px;
        }
        .search-form input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 200px;
        }
        .search-form button {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-form button:hover {
            background: #5a6fd6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .score {
            font-weight: bold;
            color: #667eea;
        }
        .actions {
            display: flex;
            gap: 8px;
        }
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-edit:hover {
            background: #e0a800;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
        }
        .pagination a:hover {
            background: #f5f5f5;
        }
        .pagination .active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination .disabled {
            color: #ccc;
            pointer-events: none;
        }
        .total {
            text-align: center;
            color: #666;
            margin-top: 15px;
        }
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .modal.show {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
        }
        .modal h2 {
            margin-top: 0;
            color: #333;
        }
        .modal .form-group {
            margin-bottom: 15px;
        }
        .modal label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        .modal input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .modal input[readonly] {
            background: #f5f5f5;
        }
        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .modal-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-confirm {
            background: #667eea;
            color: white;
        }
        .btn-confirm:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 zhpan's 学生成绩表</h1>

        <div class="header-row">
            <form class="search-form" method="GET" action="{{ route('scores.index') }}">
                <input type="text" name="keyword" placeholder="输入姓名搜索..." value="{{ $keyword ?? '' }}">
                <button type="submit">搜索</button>
            </form>
            <button class="btn-add" onclick="openAddModal()">添加</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>姓名</th>
                    <th>成绩</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse($scores as $score)
                    <tr>
                        <td>{{ $score->name }}</td>
                        <td class="score">{{ $score->score }}</td>
                        <td class="actions">
                            <button class="btn-edit" onclick="openEditModal({{ $score->id }}, '{{ $score->name }}', {{ $score->score }})">编辑</button>
                            <button class="btn-delete" onclick="openDeleteModal({{ $score->id }})">删除</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999;">
                            暂无数据
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            @if($scores->onFirstPage())
                <span class="disabled">上一页</span>
            @else
                <a href="{{ $scores->previousPageUrl() }}">上一页</a>
            @endif

            @foreach($scores->getUrlRange(max(1, $scores->currentPage() - 2), min($scores->lastPage(), $scores->currentPage() + 2)) as $page => $url)
                @if($page == $scores->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($scores->hasMorePages())
                <a href="{{ $scores->nextPageUrl() }}">下一页</a>
            @else
                <span class="disabled">下一页</span>
            @endif
        </div>

        <p class="total">共 {{ $scores->total() }} 条记录，第 {{ $scores->currentPage() }}/{{ $scores->lastPage() }} 页</p>
    </div>

    <!-- 添加 Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>添加学生成绩</h2>
            <form id="addForm" method="POST" action="{{ route('scores.store') }}">
                @csrf
                <div class="form-group">
                    <label>姓名</label>
                    <input type="text" id="addName" name="name" required>
                </div>
                <div class="form-group">
                    <label>成绩</label>
                    <input type="number" id="addScore" name="score" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">取消</button>
                    <button type="submit" class="btn-confirm" id="addSubmitBtn" disabled>确定</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 删除确认 Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>确认删除</h2>
            <p>确定要删除当前条目数据么？</p>
            <form id="deleteForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeDeleteModal()">取消</button>
                    <button type="submit" class="btn-confirm">确定</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 编辑 Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>编辑学生成绩</h2>
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>姓名</label>
                    <input type="text" id="editName" readonly>
                </div>
                <div class="form-group">
                    <label>成绩</label>
                    <input type="number" id="editScore" name="score" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">取消</button>
                    <button type="submit" class="btn-confirm" id="editSubmitBtn" disabled>确定</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 添加 Modal
        const addModal = document.getElementById('addModal');
        const addForm = document.getElementById('addForm');
        const addName = document.getElementById('addName');
        const addScore = document.getElementById('addScore');
        const addSubmitBtn = document.getElementById('addSubmitBtn');

        function openAddModal() {
            addModal.classList.add('show');
            addName.value = '';
            addScore.value = '';
            addSubmitBtn.disabled = true;
            addName.focus();
        }

        function closeAddModal() {
            addModal.classList.remove('show');
        }

        addModal.addEventListener('click', function(e) {
            if (e.target === addModal) {
                closeAddModal();
            }
        });

        function checkAddForm() {
            addSubmitBtn.disabled = !(addName.value.trim() && addScore.value.trim());
        }

        addName.addEventListener('input', checkAddForm);
        addScore.addEventListener('input', checkAddForm);

        // 删除 Modal
        const deleteModal = document.getElementById('deleteModal');
        const deleteForm = document.getElementById('deleteForm');

        function openDeleteModal(id) {
            deleteForm.action = '/score/' + id;
            deleteModal.classList.add('show');
        }

        function closeDeleteModal() {
            deleteModal.classList.remove('show');
        }

        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });

        // 编辑 Modal
        const editModal = document.getElementById('editModal');
        const editForm = document.getElementById('editForm');
        const editName = document.getElementById('editName');
        const editScore = document.getElementById('editScore');
        const editSubmitBtn = document.getElementById('editSubmitBtn');

        function openEditModal(id, name, score) {
            editForm.action = '/score/' + id;
            editName.value = name;
            editScore.value = score;
            editSubmitBtn.disabled = false;
            editModal.classList.add('show');
            editScore.focus();
        }

        function closeEditModal() {
            editModal.classList.remove('show');
        }

        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) {
                closeEditModal();
            }
        });

        editScore.addEventListener('input', function() {
            editSubmitBtn.disabled = !editScore.value.trim();
        });
    </script>
</body>
</html>