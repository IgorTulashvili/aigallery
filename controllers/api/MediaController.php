<?php

namespace app\controllers\api;

use app\models\Media;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\FileHelper;
use yii\helpers\Inflector;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\web\UnprocessableEntityHttpException;
use yii\web\UploadedFile;

class MediaController extends BaseActiveController
{
    public $modelClass = Media::class;

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['view'], $actions['delete']);

        $actions['index']['prepareDataProvider'] = function () {
            $query = Media::find()->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC]);
            $albumId = Yii::$app->request->getQueryParam('album_id');

            if ($albumId !== null && $albumId !== '') {
                $query->andWhere(['album_id' => (int) $albumId]);
            }

            return new ActiveDataProvider([
                'query' => $query,
                'pagination' => false,
            ]);
        };

        return $actions;
    }

    protected function optionalActions(): array
    {
        return ['index', 'options'];
    }

    public function verbs(): array
    {
        return [
            'index' => ['GET', 'HEAD', 'OPTIONS'],
            'upload' => ['POST', 'OPTIONS'],
            'delete' => ['DELETE', 'OPTIONS'],
            'options' => ['OPTIONS'],
        ];
    }

    public function actionUpload(): Media
    {
        $file = UploadedFile::getInstanceByName('file');
        if ($file === null) {
            throw new BadRequestHttpException('File is required.');
        }

        $uploadDir = Yii::getAlias('@app/web/uploads');
        FileHelper::createDirectory($uploadDir);

        $safeBaseName = Inflector::slug(pathinfo($file->name, PATHINFO_FILENAME));
        $safeBaseName = $safeBaseName === '' ? 'media' : $safeBaseName;
        $extension = $file->extension !== '' ? '.' . $file->extension : '';
        $fileName = $safeBaseName . '-' . Yii::$app->security->generateRandomString(8) . $extension;
        $filePath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

        if (!$file->saveAs($filePath)) {
            throw new ServerErrorHttpException('Unable to save uploaded file.');
        }

        $media = new Media();
        $media->album_id = $this->normalizeAlbumId(Yii::$app->request->post('album_id'));
        $media->title = Yii::$app->request->post('title', $file->name);
        $media->type = $this->resolveMediaType($file);
        $media->aspect_ratio = Yii::$app->request->post('aspect_ratio', $this->detectAspectRatio($filePath, $media->type));
        $media->url = rtrim(Yii::$app->request->hostInfo . Yii::$app->request->baseUrl, '/') . '/uploads/' . $fileName;

        if (!$media->save()) {
            @unlink($filePath);
            throw new UnprocessableEntityHttpException(json_encode($media->getFirstErrors(), JSON_UNESCAPED_UNICODE));
        }

        Yii::$app->response->statusCode = 201;

        return $media;
    }

    public function actionDelete($id): array
    {
        /** @var Media|null $media */
        $media = Media::findOne((int) $id);
        if ($media === null) {
            throw new NotFoundHttpException('Media not found.');
        }

        $fileName = basename((string) parse_url($media->url, PHP_URL_PATH));
        $filePath = Yii::getAlias('@app/web/uploads/' . $fileName);
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        if ($media->delete() === false) {
            throw new ServerErrorHttpException('Unable to delete media.');
        }

        Yii::$app->response->statusCode = 204;

        return [];
    }

    public function actionOptions(): void
    {
        Yii::$app->response->statusCode = 204;
    }

    private function normalizeAlbumId($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function resolveMediaType(UploadedFile $file): string
    {
        $mimeType = $file->type ?: FileHelper::getMimeType($file->tempName);
        if (is_string($mimeType) && strpos($mimeType, 'video/') === 0) {
            return 'video';
        }

        return 'image';
    }

    private function detectAspectRatio(string $filePath, string $type): ?string
    {
        if ($type !== 'image') {
            return null;
        }

        $size = @getimagesize($filePath);
        if ($size === false || empty($size[0]) || empty($size[1])) {
            return null;
        }

        $width = (int) $size[0];
        $height = (int) $size[1];
        $divisor = $this->gcd($width, $height);

        return (int) ($width / $divisor) . ':' . (int) ($height / $divisor);
    }

    private function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            $tmp = $b;
            $b = $a % $b;
            $a = $tmp;
        }

        return max($a, 1);
    }
}
