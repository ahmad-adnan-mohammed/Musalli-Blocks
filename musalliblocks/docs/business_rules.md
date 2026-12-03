# musalli Blocks — business rules

- Production records the quantity produced by date and product. Production damage is NOT recorded.
- Delivery is recorded separately from the customer order. One order may have multiple deliveries.
- Delivery entries record quantity dispatched and quantity damaged during loading/transport/delivery.
- Net quantity received by customer = dispatched quantity minus delivery damage.
- Physical stock is reduced by the full dispatched quantity (including blocks damaged after leaving the yard); damage is separately reported.
- Payments are independent of delivery. An order may have multiple payments; each payment can have a receipt reference.
- Invoice/order value, amount paid and outstanding balance are separate figures.
- Never silently overwrite historical production or sales data. Use corrections/adjustments with an audit trail.
