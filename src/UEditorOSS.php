<?php

namespace RSHDSDK\UEditorOSS;

use Exception;
use RSHDSDK\ALiYunOSS\ALiYunOSS;

/**
 * @since 2.6
 */
class UEditorOSS
{
    /**
     * @var ALiYunOSS
     */
    protected $oss;

    /**
     * @param array $ossConfig
     * @throws Exception
     */
    public function __construct($ossConfig)
    {
        $this->oss = new ALiYunOSS($ossConfig);
    }

    /**
     * @param string $object_path
     * @return string
     * @throws Exception
     */
    public function ossGetSignUrl($object_path)
    {
        return $this->oss->getSignUrl($object_path);
    }

    /**
     * @param $file_path
     * @param $object_path
     * @return string
     * @throws Exception
     */
    public function ossUploadFile($file_path, $object_path)
    {
        $result = $this->oss->uploadFile($file_path, $object_path);

        return $object_path;
    }

    /**
     * @param string $object_path
     * @return bool true 存在 false 不存在
     * @throws Exception
     */
    public function ossObjectExist($object_path)
    {
        return $this->oss->objectExist($object_path);
    }
}