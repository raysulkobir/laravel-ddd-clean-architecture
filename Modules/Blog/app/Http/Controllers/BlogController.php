<?php

namespace Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Blog\Application\DTOs\CreatePostData;
use Modules\Blog\Application\DTOs\UpdatePostData;
use Modules\Blog\Application\UseCases\CreatePostUseCase;
use Modules\Blog\Application\UseCases\DeletePostUseCase;
use Modules\Blog\Application\UseCases\GetPostsUseCase;
use Modules\Blog\Application\UseCases\GetPostUseCase;
use Modules\Blog\Application\UseCases\UpdatePostUseCase;
use Modules\Blog\Http\Requests\StorePostRequest;
use Modules\Blog\Http\Requests\UpdatePostRequest;
use Modules\Blog\Http\Resources\PostResource;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GetPostsUseCase $useCase): AnonymousResourceCollection
    {
        $posts = $useCase->execute();
        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request, CreatePostUseCase $useCase): JsonResponse
    {
        $dto = new CreatePostData(
            title: $request->input('title'),
            content: $request->input('content'),
            status: $request->input('status', 'draft')
        );

        $post = $useCase->execute($dto);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, GetPostUseCase $useCase): PostResource
    {
        $post = $useCase->execute($id);
        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, string $id, UpdatePostUseCase $useCase): PostResource
    {
        $dto = new UpdatePostData(
            title: $request->input('title'),
            content: $request->input('content'),
            status: $request->input('status')
        );

        $post = $useCase->execute($id, $dto);

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, DeletePostUseCase $useCase): JsonResponse
    {
        $useCase->execute($id);

        return response()->json(null, 204);
    }
}
