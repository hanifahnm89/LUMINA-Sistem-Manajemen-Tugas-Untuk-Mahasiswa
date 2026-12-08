<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $requestedMonth = $request->query('month');
        $date = is_string($requestedMonth) && preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', $requestedMonth)
            ? Carbon::createFromFormat('!Y-m', $requestedMonth)
            : now()->startOfMonth();

        $view = $request->query('view') === 'week' ? 'week' : 'month';
        $daysInMonth = $date->daysInMonth;
        $startDay = $date->dayOfWeekIso - 1;
        $weekCount = (int) ceil(($daysInMonth + $startDay) / 7);
        $totalCells = $weekCount * 7;
        $currentWeek = max(1, min($weekCount, $request->integer('week', 1)));

        $startWeek = $date->copy()->subDays($startDay)->addWeeks($currentWeek - 1);
        $endWeek = $startWeek->copy()->addDays(6);
        $rangeStart = $view === 'week' ? $startWeek : $date;
        $rangeEnd = $view === 'week' ? $endWeek : $date->copy()->endOfMonth();

        $tasks = Task::where('user_id', $request->session()->get('user.id'))
            ->where(function ($query) use ($rangeStart, $rangeEnd) {
                $query->whereBetween('due_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
                    ->orWhere('due_date', now()->toDateString());
            })
            ->orderBy('due_date')
            ->orderBy('time')
            ->get();

        $events = [];
        foreach ($tasks as $task) {
            $events[$task->due_date][] = [
                'id' => $task->id,
                'title' => $task->task_name,
                'course' => $task->course,
                'time' => $task->time,
            ];
        }

        return view('calendar', compact(
            'date', 'view', 'daysInMonth', 'startDay', 'totalCells', 'events',
            'currentWeek', 'weekCount', 'startWeek', 'endWeek'
        ));
    }
}