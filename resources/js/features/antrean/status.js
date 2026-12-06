import queueStatuses from '../../../queue-statuses.json'

export { queueStatuses }

export function displayStatus(status) {
  return queueStatuses[status]
}

export function statusStyle(status) {
  const entry = displayStatus(status)
  return entry && { color: entry.color, backgroundColor: entry.background, borderColor: entry.border }
}
