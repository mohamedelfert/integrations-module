<?php

namespace Modules\Integrations\Http\Controllers\Actions\IthmaarERP;

use Carbon\Carbon;
use Modules\Leads\Lead;
use Modules\Tags\Tag;
use Modules\Opportunities\Opportunity;
use Modules\Leads\Scopes\LeadsScope;
use Modules\Tasks\Http\Controllers\Actions\Tasks\CreateTaskAction;
use Modules\Notes\Http\Controllers\Actions\CreateNoteAction;
use App\Http\Helpers\CacheHelper;
use Modules\Tags\Http\Controllers\Actions\CreateTagAction;

class IthmaarERPAMFDoAction
{
    public function execute($data)
    {
        $lead = Lead::withoutGlobalScope(LeadsScope::class)->select('id', 'status_id')->where('id', $data['customer_id'])->with('assignment.assignees')->first();

        $completed_actions = [];

        foreach ($data['actions'] as $action) {
            switch ($action['type']) {
                case 'update_status':
                    $status_id = (int)CacheHelper::getDynamicListValueId(trim($action['value']), 'Status');
                    if($status_id){
                        $lead->status_id = $status_id;
                        $lead->save();
                        array_push($completed_actions, ['update_status' => true]);
                    }else{
                        array_push($completed_actions, ['update_status' => false, 'reason' => 'Status not found. please sure of using same status name in booth CRM and ERP']);
                    }
                    break;
                case 'add_note':
                    // Add Note
                    (new CreateNoteAction)->execute([
                        'subject' => 'Note',
                        'description' => $action['value'],
                        'notable_type' => get_class(new Lead)
                    ], $lead->id, get_class(new Lead));
                    array_push($completed_actions, ['add_note' => true]);
                    break;
                case 'add_task':
                    // Add Task
                    (new CreateTaskAction)->execute([
                        'priority_id' => 2, // Normal
                        'due_date' => Carbon::now()->setTimezone('UTC')->format('Y-m-d H:i'),
                        'type_id' => 1, // None
                        'status_id' => 1, // Not Started
                        'is_automated' => 0,
                        'subject' => 'Operations Task',
                        'description' => $action['value']
                    ], $lead->id, get_class(new Lead), $lead->assignment->assignees->pluck('id')->toArray());
                    array_push($completed_actions, ['add_task' => true]);
                    break;
                case 'add_tags':
                    // Add tags
                    $tags_ids = [];
                    $tags = explode(',', $action['value']);
                    $tags = array_map('trim', $tags);
                    $tags = array_unique($tags);
                    foreach ($tags as $tag) {
                        $get_tag = Tag::where('tag', $tag)->first();
                        if($get_tag){
                            $tags_ids[] = $get_tag->id;
                        }else{
                            // Create It
                            $create_it = (new CreateTagAction)->execute(['tag' => $tag], null, []);
                            if($create_it){
                                $tags_ids[] = $create_it->id;
                            }
                        }
                    }
                    if(count($tags_ids)){
                        $lead_tags_ids = $lead->tags->pluck('id')->toArray();
                        $lead_tags_ids = array_merge($lead_tags_ids, $tags_ids);
                        $lead_tags_ids = array_unique($lead_tags_ids);
                        $lead->tags()->sync([]);
                        $lead->tags()->attach($lead_tags_ids);
                        array_push($completed_actions, ['add_tags' => true]);
                    }else{
                        array_push($completed_actions, ['add_tags' => false, 'reason' => 'Tags not found and cannot be created']);
                    }
                    break;
                case 'update_opportunity':
                    $opportunity = Opportunity::where('migration_id', $action['opportunity_request_id'])->first();
                    if(isset($action['amount']) && $action['amount']){
                        $opportunity->amount = (int)$action['amount'];
                    }

                    if(isset($action['description']) && $action['description']){
                        $opportunity->description = $action['description'];
                    }

                    $opportunity_tags_ids = [];


                    if(isset($action['status']) && $action['status']){
                        $new_status = $action['status'];
                        $name_sep = " - Req. Status: ";
                        if(str_contains($opportunity->name, $name_sep)){
                            $old_name_arr = explode($name_sep, $opportunity->name);
                            $opportunity->name = $old_name_arr[0] . " " . $name_sep . $new_status;
                        }else{
                            $opportunity->name = $opportunity->name . " " . $name_sep . $new_status;
                        }

                        $tag = trim($action['status']);
                        $get_tag = Tag::where('tag', $tag)->first();
                        if($get_tag){
                            $opportunity_tags_ids[] = $get_tag->id;
                        }else{
                            // Create It
                            $create_it = (new CreateTagAction)->execute(['tag' => $tag], null, []);
                            if($create_it){
                                $opportunity_tags_ids[] = $create_it->id;
                            }
                        }
                    }
                    if(isset($action['sub_status']) && $action['sub_status']){
                        $tag = trim($action['sub_status']);
                        $get_tag = Tag::where('tag', $tag)->first();
                        if($get_tag){
                            $opportunity_tags_ids[] = $get_tag->id;
                        }else{
                            // Create It
                            $create_it = (new CreateTagAction)->execute(['tag' => $tag], null, []);
                            if($create_it){
                                $opportunity_tags_ids[] = $create_it->id;
                            }
                        }
                    }

                    if(count($opportunity_tags_ids)){
                        $current_opportunity_tags_ids = $lead->tags->pluck('id')->toArray();
                        $current_opportunity_tags_ids = array_merge($current_opportunity_tags_ids, $opportunity_tags_ids);
                        $current_opportunity_tags_ids = array_unique($current_opportunity_tags_ids);
                        $opportunity->tags()->sync([]);
                        $opportunity->tags()->attach($current_opportunity_tags_ids);
                    }
                    $opportunity->save();
                    array_push($completed_actions, ['update_opportunity' => true]);
                    break;
                default:
                    break;
            }
        }

        return $completed_actions;
    }
}