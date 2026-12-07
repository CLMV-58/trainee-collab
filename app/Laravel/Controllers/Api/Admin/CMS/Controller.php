<?php

namespace App\Laravel\Controllers\Api\Admin\CMS;

use App\Laravel\Controllers\Api\Controller as BaseController;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Api\PaginationRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Database\Eloquent\Model;

abstract class Controller extends BaseController
{
    use ResponseGenerator;

    abstract protected function page(): string;

    public function index(PaginationRequest $request)
    {
        $records = $this->model()
            ->newQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($request->integer('per_page', 10));

        return $this->collection_response($records, 'CMS_'.strtoupper($this->page()).'_LIST', 'CMS records retrieved.');
    }

    protected function store_page(array $data)
    {
        $record = $this->model()->newInstance();
        $record->fill($data);
        $record->save();

        return $this->item_response($record, 'CMS_'.strtoupper($this->page()).'_CREATED', 'CMS record created.', 201);
    }

    public function show(int $id)
    {
        $record = $this->model()->newQuery()->findOrFail($id);

        return $this->item_response($record, 'CMS_'.strtoupper($this->page()).'_DETAIL', 'CMS record retrieved.');
    }

    protected function update_page(array $data, int $id)
    {
        $record = $this->model()->newQuery()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $this->item_response($record, 'CMS_'.strtoupper($this->page()).'_UPDATED', 'CMS record updated.');
    }

    public function destroy(int $id)
    {
        $this->model()->newQuery()->findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page()).'_DELETED',
            'msg' => 'CMS record moved to the deleted list.',
        ]);
    }

    public function deleted(PaginationRequest $request)
    {
        $records = $this->model()
            ->newQuery()
            ->onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate($request->integer('per_page', 10));

        return $this->collection_response($records, 'CMS_'.strtoupper($this->page()).'_DELETED_LIST', 'Deleted CMS records retrieved.');
    }

    public function restore(int $id)
    {
        $record = $this->model()->newQuery()->onlyTrashed()->findOrFail($id);
        $record->restore();

        return $this->item_response($record, 'CMS_'.strtoupper($this->page()).'_RESTORED', 'CMS record restored.');
    }

    private function model(): CMS
    {
        return CMS::model($this->page());
    }

    private function collection_response($paginator, string $status_code, string $message)
    {
        return response()->json(array_merge([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $paginator->items(),
        ], $this->response_pagination($paginator)));
    }

    private function item_response(Model $record, string $status_code, string $message, int $http_status = 200)
    {
        return response()->json([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $record,
        ], $http_status);
    }
}
