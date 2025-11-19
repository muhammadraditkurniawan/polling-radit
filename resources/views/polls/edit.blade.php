@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Polling</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('polls.update', $poll) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label>Judul Polling <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $poll->title) }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $poll->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', $poll->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $poll->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <hr>
                <h5>Pertanyaan</h5>
                <div id="questions-container">
                    @foreach($poll->questions as $qIndex => $question)
                    <div class="border p-3 mb-3 rounded" style="background:#f9f9f9;">
                        <div class="mb-2">
                            <label>Pertanyaan #{{ $qIndex + 1 }} <span class="text-danger">*</span></label>
                            <input type="text" name="questions[{{ $qIndex }}][text]" class="form-control" value="{{ $question->text }}" required>
                        </div>

                        <div class="answers-container" data-index="{{ $qIndex }}">
                            @foreach($question->answers as $aIndex => $answer)
                            <div class="answer-item mb-2">
                                <input type="text" name="questions[{{ $qIndex }}][answers][{{ $aIndex }}][text]" class="form-control" value="{{ $answer->text }}" required>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAnswer({{ $qIndex }})">+ Jawaban</button>
                        <button type="button" class="btn btn-sm btn-outline-danger float-end" onclick="this.closest('.border').remove()">Hapus</button>
                    </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addQuestion()">+ Tambah Pertanyaan</button>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success">Update Polling</button>
                <a href="{{ route('polls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

<script>
let questionIndex = {{ $poll->questions->count() }};

function addQuestion() {
    const container = document.getElementById('questions-container');
    const qIndex = questionIndex++;

    const questionHtml = `
        <div class="border p-3 mb-3 rounded" style="background:#f9f9f9;">
            <div class="mb-2">
                <label>Pertanyaan #${qIndex + 1} <span class="text-danger">*</span></label>
                <input type="text" name="questions[${qIndex}][text]" class="form-control" required>
            </div>

            <div class="answers-container" data-index="${qIndex}">
                <div class="answer-item mb-2">
                    <input type="text" name="questions[${qIndex}][answers][0][text]" class="form-control" placeholder="Jawaban 1" required>
                </div>
                <div class="answer-item mb-2">
                    <input type="text" name="questions[${qIndex}][answers][1][text]" class="form-control" placeholder="Jawaban 2" required>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAnswer(${qIndex})">+ Jawaban</button>
            <button type="button" class="btn btn-sm btn-outline-danger float-end" onclick="this.closest('.border').remove()">Hapus</button>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', questionHtml);
}

function addAnswer(qIndex) {
    const container = document.querySelector(`.answers-container[data-index="${qIndex}"]`);
    const answerCount = container.querySelectorAll('.answer-item').length;
    const input = document.createElement('div');
    input.className = 'answer-item mb-2';
    input.innerHTML = `<input type="text" name="questions[${qIndex}][answers][${answerCount}][text]" class="form-control" placeholder="Jawaban ${answerCount + 1}" required>`;
    container.appendChild(input);
}
</script>
@endsection