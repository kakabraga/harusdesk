<?php

namespace App\Actions\Attachments;

use App\Actions\File\DeleteFileAction;
use App\Actions\File\UploadFileAction;
use App\DTOs\Attachment\CreateAttachmentDTO;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Repositories\Eloquent\Attachment\AttachmentRepositoryInterface;
use App\Repositories\Eloquent\Ticket\TicketRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class AttachFilesToTicketAction
{
    public function __construct(
        private AttachmentRepositoryInterface $attachmentRepository,
        private TicketRepositoryInterface $ticketRepository,
        private UploadFileAction $uploadFileAction,
        private ?DeleteFileAction $deleteFileAction = null
    ) {
        $this->deleteFileAction ??= new DeleteFileAction;
    }

    /**
     * @param  UploadedFile[]  $files
     * @return Attachment[]
     */
    public function execute(array $files, Ticket $ticket): array
    {
        if (empty($files)) {
            return [];
        }

        $directory = "attachments/enterprise_{$ticket->enterprise_id}/ticket_{$ticket->id}";
        $uploadedPaths = [];

        try {
            $dtos = $this->buildAttachmentDTOs($files, $directory, $ticket->id, $uploadedPaths);

            return $this->storeAttachments($dtos, $ticket);
        } catch (Throwable $exception) {
            foreach ($uploadedPaths as $path) {
                $this->deleteFileAction->execute($path);
            }

            throw $exception;
        }
    }

    /**
     * @param  UploadedFile[]  $files
     * @param  string[]  $uploadedPaths
     * @return CreateAttachmentDTO[]
     */
    private function buildAttachmentDTOs(array $files, string $directory, int $ticketId, array &$uploadedPaths): array
    {
        $dtos = [];

        foreach ($files as $file) {
            $uploadedFile = $this->uploadFileAction->execute($file, $directory);
            $uploadedPaths[] = $uploadedFile->path;

            $dtos[] = new CreateAttachmentDTO(
                ticketId: $ticketId,
                interactionId: null,
                originalName: $uploadedFile->originalName,
                path: $uploadedFile->path,
                mimeType: $uploadedFile->mimeType,
                sizeKb: $uploadedFile->sizeKb
            );
        }

        return $dtos;
    }

    /**
     * @param  CreateAttachmentDTO[]  $dtos
     * @return Attachment[]
     */
    private function storeAttachments(array $dtos, Ticket $ticket): array
    {
        return DB::transaction(function () use ($dtos, $ticket) {
            $attachments = [];

            foreach ($dtos as $dto) {
                $attachments[] = $this->attachmentRepository->create($dto);
            }

            $this->ticketRepository->updateHasAttachments($ticket, true);

            return $attachments;
        });
    }
}
