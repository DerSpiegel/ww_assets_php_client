<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


/**
 * Copy asset
 *
 * @see https://helpcenter.woodwing.com/hc/en-us/articles/360042268731-Assets-Server-REST-API-copy
 *
 * TODO: Support folderReplacePolicy, filterQuery, flattenFolders, async parameters
 */
class CopyRequest extends Request
{
    const string FILE_REPLACE_POLICY_AUTO_RENAME = 'AUTO_RENAME';
    const string FILE_REPLACE_POLICY_OVERWRITE = 'OVERWRITE';
    const string FILE_REPLACE_POLICY_OVERWRITE_IF_NEWER = 'OVERWRITE_IF_NEWER';
    const string FILE_REPLACE_POLICY_REMOVE_SOURCE = 'REMOVE_SOURCE';
    const string FILE_REPLACE_POLICY_THROW_EXCEPTION = 'THROW_EXCEPTION';
    const string FILE_REPLACE_POLICY_DO_NOTHING = 'DO_NOTHING';


    public function __construct(
        AssetsClient $assetsClient,
        readonly string $source,
        readonly string $target,
        readonly string $fileReplacePolicy = self::FILE_REPLACE_POLICY_AUTO_RENAME
    ) {
        parent::__construct($assetsClient);
    }


    public function __invoke(): ProcessResponse
    {
        $httpResponse = $this->assetsClient->serviceRequest('POST', 'copy', [
            'source' => $this->source,
            'target' => $this->target,
            'fileReplacePolicy' => $this->fileReplacePolicy
        ]);

        $this->logger->info(
            sprintf('Asset copied to <%s>', $this->target),
            [
                'method' => __METHOD__,
                'source' => $this->source,
                'target' => $this->target,
                'fileReplacePolicy' => $this->fileReplacePolicy
            ]
        );

        return ProcessResponse::createFromHttpResponse($httpResponse);
    }
}
