<?php

namespace App\Resource;

use App\Entity\Post;
use Symfony\Component\Serializer\SerializerInterface;

class PostResource {

    public function __construct(
        private SerializerInterface $serializer
    ) {}

    public function getPostItem(Post $post) {
        return $this->serializer->serialize($post, 'json', ['json_encode_options' => JSON_UNESCAPED_UNICODE ,'groups' => ['post:item']]);
    }
}
