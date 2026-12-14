<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'is_admin',
        'message',
        'attachment',
        'attachment_name',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /**
     * Validation rule shared by user and admin uploads (photos + documents, max 5 MB).
     */
    public const ATTACHMENT_RULE = 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip|max:5120';

    /**
     * Store an uploaded file and return the attributes to merge into the message.
     */
    public static function storeUpload(?\Illuminate\Http\UploadedFile $file): array
    {
        if (!$file) {
            return ['attachment' => null, 'attachment_name' => null];
        }

        return [
            'attachment' => $file->store('chat-attachments', 'public'),
            'attachment_name' => mb_substr($file->getClientOriginalName(), 0, 200),
        ];
    }

    /**
     * JSON shape used by the user widget and admin chat page.
     */
    public function toChatPayload(): array
    {
        $ext = $this->attachment ? strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION)) : null;

        return [
            'id' => $this->id,
            'is_admin' => (bool) $this->is_admin,
            'message' => $this->message ?? '',
            'attachment' => $this->attachment ? asset('storage/' . $this->attachment) : null,
            'attachment_name' => $this->attachment ? ($this->attachment_name ?: basename($this->attachment)) : null,
            'attachment_is_image' => $ext ? in_array($ext, self::IMAGE_EXTENSIONS, true) : false,
            'time' => $this->created_at->format('H:i'),
            'date' => $this->created_at->format('d M Y'),
        ];
    }
}
