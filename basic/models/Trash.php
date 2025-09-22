<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Модель для работы с корзиной
 */
class Trash extends ActiveRecord
{
    public static function tableName()
    {
        return 'trash'; // Специальная таблица не нужна, используем существующие с флагом deleted_at
    }

    /**
     * Получает все элементы в корзине
     */
    public static function getTrashItems()
    {
        $folders = Folder::find()
            ->where(['IS NOT', 'deleted_at', null])
            ->orderBy(['deleted_at' => SORT_DESC])
            ->all();

        $files = File::find()
            ->where(['IS NOT', 'deleted_at', null])
            ->orderBy(['deleted_at' => SORT_DESC])
            ->all();

        return [
            'folders' => $folders,
            'files' => $files,
        ];
    }

    /**
     * Восстанавливает элемент из корзины
     */
    public static function restoreItem($type, $id)
    {
        if ($type === 'folder') {
            $item = Folder::findOne($id);
        } elseif ($type === 'file') {
            $item = File::findOne($id);
        } else {
            return false;
        }

        if (!$item || $item->deleted_at === null) {
            return false;
        }

        // Восстанавливаем элемент
        $item->deleted_at = null;
        $item->deleted_by = null;

        // Для папок восстанавливаем оригинальный путь
        if ($type === 'folder' && !empty($item->original_path)) {
            $item->path = $item->original_path;
            $item->original_path = null;
        }

        return $item->save();
    }

    /**
     * Полностью удаляет элемент из системы
     */
    public static function purgeItem($type, $id)
    {
        if ($type === 'folder') {
            $item = Folder::findOne($id);
        } elseif ($type === 'file') {
            $item = File::findOne($id);
        } else {
            return false;
        }

        if (!$item) {
            return false;
        }

        // Для файлов удаляем физический файл
        if ($type === 'file' && $item->file_name) {
            $filePath = Yii::getAlias('@webroot/uploads/') . $item->file_name;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Для папок рекурсивно удаляем всё содержимое
        if ($type === 'folder') {
            self::purgeFolderContent($id);
        }

        return $item->delete() !== false;
    }

    /**
     * Рекурсивно удаляет содержимое папки
     */
    private static function purgeFolderContent($folderId)
    {
        // Удаляем подпапки
        $subfolders = Folder::find()->where(['parent_id' => $folderId])->all();
        foreach ($subfolders as $subfolder) {
            self::purgeItem('folder', $subfolder->id);
        }

        // Удаляем файлы
        $files = File::find()->where(['folder_id' => $folderId])->all();
        foreach ($files as $file) {
            self::purgeItem('file', $file->id);
        }
    }

    /**
     * Очищает всю корзину
     */
    public static function emptyTrash()
    {
        $success = true;

        // Удаляем все файлы из корзины
        $files = File::find()->where(['IS NOT', 'deleted_at', null])->all();
        foreach ($files as $file) {
            if (!self::purgeItem('file', $file->id)) {
                $success = false;
            }
        }

        // Удаляем все папки из корзины
        $folders = Folder::find()->where(['IS NOT', 'deleted_at', null])->all();
        foreach ($folders as $folder) {
            if (!self::purgeItem('folder', $folder->id)) {
                $success = false;
            }
        }

        return $success;
    }
}