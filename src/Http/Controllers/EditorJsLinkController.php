<?php

declare(strict_types=1);

namespace Rrustam\MoonshineEditorJs\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Rrustam\MoonshineEditorJs\Http\Requests\LoadDataByLinkRequest;
use Rrustam\MoonshineEditorJs\Support\LoadDataByLink;

class EditorJsLinkController extends Controller
{
    /**
     * Determine microdata for the given file.
     */
    public function fetch(LoadDataByLinkRequest $request): JsonResponse
    {
        return LoadDataByLink::loadData($request->url);
    }
}
