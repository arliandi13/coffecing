<?php
namespace App\Models;
use CodeIgniter\Model;

class FeedbackModel extends Model
{
    protected $table = 'feedback';
    protected $allowedFields = ['name', 'email', 'message', 'created_at'];
    protected $useTimestamps = true;
}
