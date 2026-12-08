@extends('portal._layouts.main')

@section('content')
    <div class="container-fluid py-4 py-md-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                    Content Management
                </p>
                <h1 class="h3 fw-bold text-dark mb-1">Manage Your Articles</h1>
                <p class="text-secondary mb-0">Your published articles are visible on the public website.</p>
            </div>
            <a href="{{ route('portal.articles.deleted') }}" class="btn btn-warning d-inline-flex align-items-center gap-2">
                <i class="bi bi-archive"></i>
                <span>Archive</span>
                @if(isset($deleted_articles_count))
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                        {{ $deleted_articles_count }}
                    </span>
                @endif
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Create Article</h2>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="new-name" class="form-label fw-semibold">Title</label>
                        <input id="new-name" name="name" value="{{ old('name') }}" required maxlength="255"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-description" class="form-label fw-semibold">Article content</label>
                        <textarea id="new-description" name="description" rows="5"
                            class="form-control article-editor @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="new-description-error" class="invalid-feedback">Article content is required.</div>
                    </div>
                    <div class="mb-3">
                        <label for="new-image" class="form-label fw-semibold">Image</label>
                        <input id="new-image" type="file" name="image" accept=".jpg,.jpeg,.png" required
                            class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Create Article</button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Your Articles</h2>
            <span class="text-secondary small">{{ $articles->total() }} total</span>
        </div>

        @forelse ($articles as $article)
            <div class="card shadow-sm border-0 mb-3">
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="id" value="{{ $article->id }}">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row gap-4">
                            @if ($article->filename && $article->directory)
                                <img src="{{ asset(rtrim($article->directory, '/') . '/thumbnails/' . $article->filename) }}"
                                    alt="{{ $article->name }}" class="rounded object-fit-cover" width="160"
                                    height="120">
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span
                                        class="badge {{ ($article->status ?? 'active') === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                        {{ ucfirst($article->status ?? 'active') }}
                                    </span>
                                    @if ($article->is_featured)
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            Featured
                                        </span>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="name-{{ $article->id }}" class="form-label fw-semibold">Title</label>
                                    <input id="name-{{ $article->id }}" name="name"
                                        value="{{ old('name', $article->name) }}" required maxlength="255"
                                        class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="description-{{ $article->id }}" class="form-label fw-semibold">Article
                                        content</label>
                                    <textarea id="description-{{ $article->id }}" name="description" rows="5"
                                        class="form-control article-editor @error('description') is-invalid @enderror">{{ old('description', $article->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="description-{{ $article->id }}-error" class="invalid-feedback">
                                        Article content is required.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="image-{{ $article->id }}" class="form-label fw-semibold">Replace image
                                        (optional)
                                    </label>
                                    <input id="image-{{ $article->id }}" type="file" name="image"
                                        accept=".jpg,.jpeg,.png" class="form-control @error('image') is-invalid @enderror">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="card-footer bg-white text-end">
                    <form action="" method="POST" onsubmit="return confirm('Delete this article?')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $article->id }}">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete Article</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <p class="text-secondary mb-0">You have not created any articles yet.</p>
                </div>
            </div>
        @endforelse

        @if ($articles->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
    <script>
        const articleEditorToolbar = [
            'heading', '|',
            'bold', 'italic', 'underline', '|',
            'bulletedList', 'numberedList', 'link', '|',
            'fontColor', 'fontBackgroundColor', '|',
            'undo', 'redo'
        ];

        const articleEditorHeading = {
            options: [{
                    model: 'paragraph',
                    title: 'Paragraph',
                    class: 'ck-heading_paragraph'
                },
                {
                    model: 'heading1',
                    view: 'h1',
                    title: 'Heading 1',
                    class: 'ck-heading_heading1'
                },
                {
                    model: 'heading2',
                    view: 'h2',
                    title: 'Heading 2',
                    class: 'ck-heading_heading2'
                },
                {
                    model: 'heading3',
                    view: 'h3',
                    title: 'Heading 3',
                    class: 'ck-heading_heading3'
                }
            ]
        };

        function hasArticleContent(data) {
            return data
                .replace(/<[^>]*>/g, '')
                .replace(/&nbsp;|&#160;/gi, ' ')
                .trim().length > 0;
        }

        document.querySelectorAll('.article-editor').forEach(textarea => {
            const form = textarea.closest('form');
            const feedback = document.getElementById(`${textarea.id}-error`);
            let submitAttempted = false;

            ClassicEditor.create(textarea, {
                toolbar: articleEditorToolbar,
                heading: articleEditorHeading
            }).then(editor => {
                const syncArticleContent = () => {
                    textarea.value = editor.getData();

                    if (submitAttempted) {
                        const hasContent = hasArticleContent(textarea.value);
                        feedback.classList.toggle('d-block', !hasContent);
                    }
                };

                editor.model.document.on('change:data', syncArticleContent);
                form.addEventListener('submit', event => {
                    syncArticleContent();
                    submitAttempted = true;

                    if (!hasArticleContent(textarea.value)) {
                        event.preventDefault();
                        feedback.classList.add('d-block');
                        editor.editing.view.focus();
                    }
                });
            }).catch(error => console.error(error));
        });
    </script>
@endsection
